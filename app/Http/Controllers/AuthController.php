<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Máximo de tentativas de login por IP
     */
    const MAX_LOGIN_ATTEMPTS = 5;
    
    /**
     * Tempo de bloqueio em segundos
     */
    const LOCKOUT_TIME = 300; // 5 minutos

    /**
     * Login do usuário
     */
    public function login(Request $request)
    {
        try {
            // Validação básica
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:6',
                'remember' => 'boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $email = $request->email;
            $ip = $request->ip();

            // Verificar rate limiting
            if ($this->isRateLimited($ip, $email)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Muitas tentativas de login. Tente novamente em ' . 
                                ceil(self::LOCKOUT_TIME / 60) . ' minutos.'
                ], 429);
            }

            // Verificar se o usuário existe
            $user = User::where('email', $email)->first();
            
            if (!$user) {
                $this->incrementLoginAttempts($ip, $email);
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciais inválidas'
                ], 401);
            }

            // Tentar autenticar
            if (!Auth::attempt([
                'email' => $email,
                'password' => $request->password
            ], $request->boolean('remember'))) {
                
                $this->incrementLoginAttempts($ip, $email);
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciais inválidas'
                ], 401);
            }

            // Login bem-sucedido
            $user = Auth::user();
            
            // Limpar tentativas de login
            $this->clearLoginAttempts($ip, $email);
            
            // Gerar token
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar
                ],
                'token' => $token
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }

    /**
     * Logout do usuário
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            
            if ($user) {
                $user->tokens()->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Logout realizado com sucesso'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao fazer logout'
            ], 500);
        }
    }

    /**
     * Obter dados do usuário autenticado
     */
    public function user(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    /**
     * Verificar se o IP está limitado
     */
    private function isRateLimited($ip, $email)
    {
        $key = "login_attempts:{$ip}:{$email}";
        return RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS);
    }

    /**
     * Incrementar tentativas de login
     */
    private function incrementLoginAttempts($ip, $email)
    {
        $key = "login_attempts:{$ip}:{$email}";
        RateLimiter::hit($key, self::LOCKOUT_TIME);
    }

    /**
     * Limpar tentativas de login
     */
    private function clearLoginAttempts($ip, $email)
    {
        $key = "login_attempts:{$ip}:{$email}";
        RateLimiter::clear($key);
    }
}

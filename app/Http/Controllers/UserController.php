<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Listar todos os usuários
     */
    public function index()
    {
        try {
                        $users = User::select('id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'blocked_at', 'created_at')
                         ->orderBy('created_at', 'desc')
                         ->get();

            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar usuários: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar usuário específico
     */
    public function show($id)
    {
        try {
            $user = User::select('id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'created_at')
                       ->find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar usuário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar novo usuário
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'cpf' => 'required|string|size:14|unique:users,cpf',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|max:20',
                'password' => 'required|string|min:6',
                'role' => 'required|in:Administrador,Usuário',
                'avatar' => 'nullable|string',
                'is_active' => 'nullable|boolean',
                'is_blocked' => 'nullable|boolean',
                'block_reason' => 'nullable|string|max:500'
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'cpf' => $validated['cpf'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'avatar' => $validated['avatar'] ?? null,
                'is_active' => isset($validated['is_active']) ? filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN) : true,
                'is_blocked' => isset($validated['is_blocked']) ? filter_var($validated['is_blocked'], FILTER_VALIDATE_BOOLEAN) : false,
                'block_reason' => $validated['is_blocked'] ? ($validated['block_reason'] ?? 'Bloqueado pelo administrador') : null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuário criado com sucesso',
                'data' => $user->only(['id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'blocked_at', 'created_at'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar usuário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar usuário
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'cpf' => 'required|string|size:14|unique:users,cpf,' . $id,
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'required|string|max:20',
                'password' => 'nullable|string|min:6',
                'role' => 'required|in:Administrador,Usuário',
                'avatar' => 'nullable|string',
                'is_active' => 'nullable|boolean',
                'is_blocked' => 'nullable|boolean',
                'block_reason' => 'nullable|string|max:500'
            ]);

            error_log('Dados recebidos para atualização: ' . json_encode($validated));
            error_log('Valor de is_active recebido: ' . ($validated['is_active'] ?? 'não definido'));
            
            $user->name = $validated['name'];
            $user->cpf = $validated['cpf'];
            $user->email = $validated['email'];
            $user->phone = $validated['phone'];
            $user->role = $validated['role'];
            $user->avatar = $validated['avatar'] ?? null;
            $user->is_active = isset($validated['is_active']) ? filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN) : $user->is_active;
            $user->is_blocked = isset($validated['is_blocked']) ? filter_var($validated['is_blocked'], FILTER_VALIDATE_BOOLEAN) : $user->is_blocked;
            
            error_log('Valor de is_active após atribuição: ' . $user->is_active);
            
            if ($validated['is_blocked']) {
                $user->block_reason = $validated['block_reason'] ?? 'Bloqueado pelo administrador';
                $user->blocked_at = now();
            } else {
                $user->block_reason = null;
                $user->blocked_at = null;
            }

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Usuário atualizado com sucesso',
                'data' => $user->only(['id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'blocked_at', 'created_at'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar usuário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Excluir usuário
     */
    public function destroy($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Não permitir excluir o próprio usuário logado
            if ($user->id === request()->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível excluir seu próprio usuário'
                ], 400);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuário excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir usuário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ativar/Inativar usuário
     */
    public function toggleStatus($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Não permitir alterar status do próprio usuário logado
            if ($user->id === request()->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível alterar seu próprio status'
                ], 400);
            }

            $user->is_active = !$user->is_active;
            $user->save();

            $status = $user->is_active ? 'ativado' : 'inativado';

            return response()->json([
                'success' => true,
                'message' => "Usuário {$status} com sucesso",
                'data' => $user->only(['id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'blocked_at', 'created_at'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao alterar status do usuário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bloquear/Desbloquear usuário
     */
    public function toggleBlock($id, Request $request)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Não permitir bloquear o próprio usuário logado
            if ($user->id === request()->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível bloquear seu próprio usuário'
                ], 400);
            }

            if ($user->is_blocked) {
                // Desbloquear usuário
                $user->is_blocked = false;
                $user->blocked_at = null;
                $user->block_reason = null;
                $message = 'desbloqueado';
            } else {
                // Bloquear usuário
                $user->is_blocked = true;
                $user->blocked_at = now();
                $user->block_reason = $request->input('reason', 'Bloqueado pelo administrador');
                $message = 'bloqueado';
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => "Usuário {$message} com sucesso",
                'data' => $user->only(['id', 'name', 'cpf', 'email', 'phone', 'role', 'avatar', 'is_active', 'is_blocked', 'blocked_at', 'created_at'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao alterar bloqueio do usuário: ' . $e->getMessage()
            ], 500);
        }
    }
}

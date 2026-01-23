<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $barbershopId = $request->header('X-Barbershop-Id', $request->input('barbershop_id'));

        if (!$barbershopId) {
            return response()->json([
                'success' => false,
                'message' => 'Barbearia não informada.'
            ], 400);
        }

        $user = $request->user();

        if (!$user || !$user->barbershops()->where('barbershop_id', $barbershopId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado para esta barbearia.'
            ], 403);
        }

        $request->attributes->set('barbershop_id', (int) $barbershopId);

        return $next($request);
    }
}

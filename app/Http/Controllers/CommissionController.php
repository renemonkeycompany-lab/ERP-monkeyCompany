<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $query = Commission::with(['professional', 'appointment'])
                ->where('barbershop_id', $barbershopId);

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            $commissions = $query->orderByDesc('created_at')->get();

            return response()->json([
                'success' => true,
                'data' => $commissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar comissões: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Commission $commission)
    {
        try {
            $this->ensureTenant($request, $commission->barbershop_id);

            $validated = $request->validate([
                'status' => 'required|in:pending,paid',
                'paid_at' => 'nullable|date',
            ]);

            $commission->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Comissão atualizada com sucesso',
                'data' => $commission,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar comissão: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para esta comissão.');
        }
    }
}

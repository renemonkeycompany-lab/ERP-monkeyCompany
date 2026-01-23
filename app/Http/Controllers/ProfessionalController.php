<?php

namespace App\Http\Controllers;

use App\Models\Professional;
use Illuminate\Http\Request;

class ProfessionalController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $professionals = Professional::where('barbershop_id', $barbershopId)
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $professionals,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar profissionais: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:30',
                'commission_rate' => 'nullable|numeric|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');

            $professional = Professional::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profissional criado com sucesso',
                'data' => $professional,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar profissional: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, Professional $professional)
    {
        try {
            $this->ensureTenant($request, $professional->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $professional,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar profissional: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Professional $professional)
    {
        try {
            $this->ensureTenant($request, $professional->barbershop_id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:30',
                'commission_rate' => 'nullable|numeric|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $professional->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profissional atualizado com sucesso',
                'data' => $professional,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar profissional: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Professional $professional)
    {
        try {
            $this->ensureTenant($request, $professional->barbershop_id);

            $professional->delete();

            return response()->json([
                'success' => true,
                'message' => 'Profissional removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover profissional: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este profissional.');
        }
    }
}

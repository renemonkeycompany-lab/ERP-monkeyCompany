<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $services = Service::where('barbershop_id', $barbershopId)
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $services,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar serviços: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'duration_minutes' => 'required|integer|min:10',
                'price' => 'required|numeric|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');

            $service = Service::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Serviço criado com sucesso',
                'data' => $service,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar serviço: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, Service $service)
    {
        try {
            $this->ensureTenant($request, $service->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $service,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar serviço: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Service $service)
    {
        try {
            $this->ensureTenant($request, $service->barbershop_id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'duration_minutes' => 'required|integer|min:10',
                'price' => 'required|numeric|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $service->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Serviço atualizado com sucesso',
                'data' => $service,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar serviço: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Service $service)
    {
        try {
            $this->ensureTenant($request, $service->barbershop_id);

            $service->delete();

            return response()->json([
                'success' => true,
                'message' => 'Serviço removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover serviço: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este serviço.');
        }
    }
}

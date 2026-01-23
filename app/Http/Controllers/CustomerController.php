<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $customers = Customer::where('barbershop_id', $barbershopId)
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $customers,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar clientes: ' . $e->getMessage(),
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
                'birthday' => 'nullable|date',
                'notes' => 'nullable|string',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');

            $customer = Customer::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cliente criado com sucesso',
                'data' => $customer,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar cliente: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, Customer $customer)
    {
        try {
            $this->ensureTenant($request, $customer->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $customer,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar cliente: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Customer $customer)
    {
        try {
            $this->ensureTenant($request, $customer->barbershop_id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:30',
                'birthday' => 'nullable|date',
                'notes' => 'nullable|string',
                'is_active' => 'nullable|boolean',
            ]);

            $customer->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cliente atualizado com sucesso',
                'data' => $customer,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar cliente: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Customer $customer)
    {
        try {
            $this->ensureTenant($request, $customer->barbershop_id);

            $customer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cliente removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover cliente: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este cliente.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use Illuminate\Http\Request;

class BarbershopController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershops = $request->user()->barbershops()->orderBy('name')->get();

            return response()->json([
                'success' => true,
                'data' => $barbershops,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar barbearias: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'document' => 'nullable|string|max:30',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:30',
                'city' => 'nullable|string|max:120',
                'state' => 'nullable|string|size:2',
                'timezone' => 'nullable|string|max:60',
            ]);

            $barbershop = Barbershop::create($validated);
            $request->user()->barbershops()->attach($barbershop->id, [
                'role' => 'admin',
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barbearia criada com sucesso',
                'data' => $barbershop,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar barbearia: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Barbershop $barbershop)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'document' => 'nullable|string|max:30',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:30',
                'city' => 'nullable|string|max:120',
                'state' => 'nullable|string|size:2',
                'timezone' => 'nullable|string|max:60',
                'is_active' => 'nullable|boolean',
            ]);

            $barbershop->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Barbearia atualizada com sucesso',
                'data' => $barbershop,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar barbearia: ' . $e->getMessage(),
            ], 500);
        }
    }
}

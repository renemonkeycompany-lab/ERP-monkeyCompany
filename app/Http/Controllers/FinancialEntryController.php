<?php

namespace App\Http\Controllers;

use App\Models\FinancialEntry;
use Illuminate\Http\Request;

class FinancialEntryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $query = FinancialEntry::where('barbershop_id', $barbershopId);

            if ($request->filled('type')) {
                $query->where('type', $request->input('type'));
            }

            if ($request->filled('category')) {
                $query->where('category', $request->input('category'));
            }

            $entries = $query->orderByDesc('paid_at')->get();

            return response()->json([
                'success' => true,
                'data' => $entries,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar lançamentos: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:income,expense',
                'category' => 'required|string|max:120',
                'description' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|max:60',
                'paid_at' => 'nullable|date',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');
            $validated['created_by'] = $request->user()?->id;

            $entry = FinancialEntry::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Lançamento criado com sucesso',
                'data' => $entry,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar lançamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, FinancialEntry $financialEntry)
    {
        try {
            $this->ensureTenant($request, $financialEntry->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $financialEntry,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar lançamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, FinancialEntry $financialEntry)
    {
        try {
            $this->ensureTenant($request, $financialEntry->barbershop_id);

            $validated = $request->validate([
                'type' => 'required|in:income,expense',
                'category' => 'required|string|max:120',
                'description' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|max:60',
                'paid_at' => 'nullable|date',
            ]);

            $financialEntry->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Lançamento atualizado com sucesso',
                'data' => $financialEntry,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar lançamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, FinancialEntry $financialEntry)
    {
        try {
            $this->ensureTenant($request, $financialEntry->barbershop_id);

            $financialEntry->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lançamento removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover lançamento: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este lançamento.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            $barbershopId = $request->attributes->get('barbershop_id');
            $products = Product::where('barbershop_id', $barbershopId)
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $products,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar produtos: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'nullable|string|max:100',
                'cost_price' => 'nullable|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'stock' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['barbershop_id'] = $request->attributes->get('barbershop_id');

            $product = Product::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Produto criado com sucesso',
                'data' => $product,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, Product $product)
    {
        try {
            $this->ensureTenant($request, $product->barbershop_id);

            return response()->json([
                'success' => true,
                'data' => $product,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, Product $product)
    {
        try {
            $this->ensureTenant($request, $product->barbershop_id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'nullable|string|max:100',
                'cost_price' => 'nullable|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'stock' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $product->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Produto atualizado com sucesso',
                'data' => $product,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Product $product)
    {
        try {
            $this->ensureTenant($request, $product->barbershop_id);

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produto removido com sucesso',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureTenant(Request $request, int $barbershopId): void
    {
        $currentBarbershop = $request->attributes->get('barbershop_id');

        if ($currentBarbershop !== $barbershopId) {
            abort(403, 'Acesso negado para este produto.');
        }
    }
}

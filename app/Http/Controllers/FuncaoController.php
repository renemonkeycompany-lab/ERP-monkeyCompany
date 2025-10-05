<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcao;
use Illuminate\Support\Facades\Validator;

class FuncaoController extends Controller
{
    /**
     * Listar todas as funções
     */
    public function index()
    {
        try {
            $funcoes = Funcao::all();
            
            return response()->json([
                'success' => true,
                'data' => $funcoes,
                'message' => 'Funções listadas com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar funções: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar função específica
     */
    public function show($id)
    {
        try {
            $funcao = Funcao::find($id);
            
            if (!$funcao) {
                return response()->json([
                    'success' => false,
                    'message' => 'Função não encontrada'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $funcao,
                'message' => 'Função encontrada com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar função: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar nova função
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|min:3|max:100|unique:funcoes',
                'status' => 'required|boolean',
                'descricao' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $funcao = Funcao::create([
                'nome' => $request->nome,
                'status' => $request->status,
                'descricao' => $request->descricao
            ]);

            return response()->json([
                'success' => true,
                'data' => $funcao,
                'message' => 'Função criada com sucesso'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar função: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar função
     */
    public function update(Request $request, $id)
    {
        try {
            $funcao = Funcao::find($id);
            
            if (!$funcao) {
                return response()->json([
                    'success' => false,
                    'message' => 'Função não encontrada'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|min:3|max:100|unique:funcoes,nome,' . $id,
                'status' => 'required|boolean',
                'descricao' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $funcao->update([
                'nome' => $request->nome,
                'status' => $request->status,
                'descricao' => $request->descricao
            ]);

            return response()->json([
                'success' => true,
                'data' => $funcao,
                'message' => 'Função atualizada com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar função: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Excluir função
     */
    public function destroy($id)
    {
        try {
            $funcao = Funcao::find($id);
            
            if (!$funcao) {
                return response()->json([
                    'success' => false,
                    'message' => 'Função não encontrada'
                ], 404);
            }

            $funcao->delete();

            return response()->json([
                'success' => true,
                'message' => 'Função excluída com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir função: ' . $e->getMessage()
            ], 500);
        }
    }
}

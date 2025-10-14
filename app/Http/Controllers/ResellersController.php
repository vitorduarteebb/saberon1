<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResellersController extends Controller
{
    public function index()
    {
        // Busca revendedores e contagem de alunos associados
        $resellers = DB::table('resellers')
            ->select('resellers.id','resellers.name','resellers.cota_maxima','resellers.status')
            ->orderBy('name')
            ->get()
            ->map(function ($r) {
                $utilizados = DB::table('users')->where('reseller_id', $r->id)->count();
                return [
                    'id' => $r->id,
                    'name' => $r->name,
                    'cota_maxima' => (int)$r->cota_maxima,
                    'status' => $r->status,
                    'utilizados' => $utilizados,
                    'percent' => $r->cota_maxima > 0 ? min(100, round($utilizados * 100 / $r->cota_maxima)) : 0,
                ];
            });

        return view('admin.revendedores', [ 'resellers' => $resellers ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cota_maxima' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            DB::table('resellers')->insert([
                'name' => $request->name,
                'cota_maxima' => $request->cota_maxima,
                'status' => $request->status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Revendedor criado com sucesso!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao criar revendedor: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:resellers,id',
            'name' => 'required|string|max:255',
            'cota_maxima' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // Verificar quantos usuários já estão associados a este revendedor
            $usuariosAtuais = DB::table('users')->where('reseller_id', $request->id)->count();
            
            // Não permitir cota menor que usuários já cadastrados
            if ($request->cota_maxima < $usuariosAtuais) {
                return response()->json([
                    'success' => false, 
                    'message' => "Não é possível definir cota menor que {$usuariosAtuais} (número atual de usuários associados)"
                ]);
            }

            DB::table('resellers')
                ->where('id', $request->id)
                ->update([
                    'name' => $request->name,
                    'cota_maxima' => $request->cota_maxima,
                    'status' => $request->status,
                    'updated_at' => now(),
                ]);

            return response()->json(['success' => true, 'message' => 'Revendedor atualizado com sucesso!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao atualizar revendedor: ' . $e->getMessage()]);
        }
    }

    public function info($id)
    {
        try {
            $reseller = DB::table('resellers')->where('id', $id)->first();
            
            if (!$reseller) {
                return response()->json(['success' => false, 'message' => 'Revendedor não encontrado']);
            }

            $utilizados = DB::table('users')->where('reseller_id', $id)->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $reseller->id,
                    'name' => $reseller->name,
                    'cota_maxima' => $reseller->cota_maxima,
                    'status' => $reseller->status,
                    'utilizados' => $utilizados,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao buscar informações: ' . $e->getMessage()]);
        }
    }
}



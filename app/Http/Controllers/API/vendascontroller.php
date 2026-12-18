<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\vendas;
use Illuminate\Http\Request;

class vendascontroller extends Controller
{
    /**
     * Lista os nomes dos itens vendidos e o valor total das vendas.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        return response()->json([
            "itens" => vendas::pluck('nome'),
            "total_value" => vendas::sum('valor')
        ]);
    }

    /**
     * Cadastra uma nova venda.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $venda = vendas::create($request->only(['nome', 'valor']));

        return response()->json($venda, 201);
    }

    /**
     * Exibe uma venda específica.
     *
     * @param  \App\Models\vendas  $vendas
     * @return \App\Models\vendas
     */
    public function show(vendas $vendas)
    {
        return $vendas;
    }

    /**
     * Atualiza uma venda existente.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\vendas  $vendas
     * @return \App\Models\vendas
     */
    public function update(Request $request, vendas $vendas)
    {
        $vendas->update($request->only(['nome', 'valor']));

        return $vendas;
    }

    /**
     * Remove uma venda.
     *
     * @param  \App\Models\vendas  $vendas
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(vendas $vendas)
    {
        $vendas->delete();

        return response()->json(null, 204);
    }
}

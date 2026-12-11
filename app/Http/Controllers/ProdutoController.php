<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarProdutoRequest;
use App\Http\Requests\CriarProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;

class ProdutoController extends Controller
{

    public function criarUm(CriarProdutoRequest $req)
    {
        $body = $req->validated();

        $categoria_verify = Categoria::query()->where("id", $body["categoria_id"])->exists();

        if (!$categoria_verify) {
            return response()->json([
                "mensagem" => "A categoria do produto precisa existir!",
            ], 409);
        }

        $data = Produto::query()->create($body);
        return response()->json([
            "mensagem" => "produto criado com sucesso!",
            "resposta" => $data
        ]);
    }
    public function buscarTodos()
    {
        $data = Produto::all();
        if ($data->isEmpty()) {
            return response()->json([
                "mensagem" => "nenhum produto encontrado"
            ]);
        }

        return response()->json([
            "mensagem" => "Lista de produtos",
            "resposta" => $data
        ]);
    }

    public function buscarUm(string $id)
    {
        $data = Produto::query()->find($id);
        if ($data == null) {
            return response()->json([
                "mensagem" => "Nenhum produto encontrado"
            ], 404);
        }
        $categoria_produto =  Categoria::query()->find($data->categoria_id);
        return response()->json([
            "mensagem" => "Produto encontrado",
            "resposta" => [
                "produto" => $data,
                "categoria" => $categoria_produto
            ]
        ], 404);
    }

    public function atualizarUm(AtualizarProdutoRequest $req, string $id)
    {
        $body = $req->validated();
        $data = Produto::query()->find($id);

        $categoria_verify = Categoria::query()->where("id", $body["categoria_id"])->exists();

        if (!$categoria_verify) {
            return response()->json([
                "mensagem" => "A categoria do produto precisa existir!",
            ], 409);
        }

        if ($data == null) {
            return response()->json([
                "mensagem" => "Nenhum produto encontrado"
            ], 404);
        }

        $data->update($body);

        return response()->noContent();
    }

    public function deletarUm(string $id)
    {
        $data = Produto::query()->find($id);
        if ($data == null) {
            return response()->json([
                "mensagem" => "Nenhum produto encontrado"
            ], 404);
        }

        $data->delete();

       return response()->noContent();
    }
}

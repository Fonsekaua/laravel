<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all = Categoria::all();

        if ($all->isEmpty()) {
            return response()->json([
                "mensagem" => "Nenhuma categoria encontrada",
            ], 404);
        }


        return response()->json([
            "mensagem" => "Lista de categorias",
            "categorias" => $all
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoriaRequest $request)
    {
        $body = $request->validated();
        //Forma para betinhas
        // $categoria = Categoria::query()->create($body);

        //Forma para Alphas
        $categoria = new Categoria();
        $categoria->nome = $body["nome"];

        $categoria->save();

        return response()->json([
            "mensagem" => "Categoria criada com sucesso",
            "categoria" => $categoria
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            //Primeira forma
            $categoria = Categoria::query()->findOrFail($id);

            //Segunda forma
            //$categoria = Categoria::query()->where("id", $id)->firstOrFail();
            return response()->json([
                "mensagem" => "Categoria encontrada",
                "categorias" => $categoria
            ], 200);
        } catch (ModelNotFoundException $e) {
            # code...
            return response()->json([
                "mensagem" => "Nenhuma categoria encontrada"
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoriaRequest $request, string $id)
    {
        $body = $request->validated();
        $categoria = Categoria::query()->findOrFail($id);
        $update = $categoria->update($body);

        return $update;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categoria = Categoria::query()->findOrFail($id);
        $delete = $categoria->delete();

        return $delete;
    }
}

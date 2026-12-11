<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("laravel", [InicioController::class, "inicio"]);

Route::apiResource("categorias", CategoriaController::class);

// Route::prefix("/produtos", function(Route $route) {
//     $route->get("/", [ProdutoController::class, "buscarTodos"]);
//     $route->get("/{id}", [ProdutoController::class, "buscarUm"]);
//     $route->put("/", [ProdutoController::class, "atualizarUm"]);
//     $route->delete("/", [ProdutoController::class, "deletarUm"]);
// });

Route::prefix("/produtos")->group(function () {
        Route::post("/", [ProdutoController::class, "criarUm"]);
        Route::get("/", [ProdutoController::class, "buscarTodos"]);
        Route::get("/{id}", [ProdutoController::class, "buscarUm"]);
        Route::put("/{id}", [ProdutoController::class, "atualizarUm"]);
        Route::delete("/{id}", [ProdutoController::class, "deletarUm"]);
});

Route::prefix("/usuarios")->group(function () {
        Route::post("/", [UserController::class, "criarUm"]);
        Route::post("/login", [UserController::class, "login"]);
        Route::get("/", [UserController::class, "buscarTodos"]);
        Route::get("/{id}", [UserController::class, "buscarUm"]);
        Route::put("/{id}", [UserController::class, "atualizarUm"]);
        Route::delete("/{id}", [UserController::class, "deletarUm"]);
});

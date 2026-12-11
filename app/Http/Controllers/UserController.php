<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarUserRequest;
use App\Http\Requests\CriarUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function criarUm(CriarUserRequest $req)
    {
        $body = $req->validated();
        $email = $body['email'];
        $user = new User();
        $existe = User::query()->where("email", $email)->exists();

        if ($existe) {
            return response()->json([
                "mensagem" => "Email já cadastrado em nosso sistema",
            ], 409);
        }

        foreach ($body as $campo => $valor) {
            if ($campo === "password") {
                $user[$campo] = Hash::make($valor);
            } else {
                $user[$campo] = $valor;
            }
        }

        $user->save();

        return response()->json([
            'mensagem' => "Usuario criado com sucesso!",
            "resposta" => $user
        ], 201);
    }
    public function login(LoginUserRequest $req)
    {
        $body = $req->validated();
        $email = $body['email'];
        $password = $body['password'];
        $user = User::query()->where("email", $email)->first();

        if ($user == null) {
            return response()->json([
                "mensagem" => 'email ou senha invalidos'
            ], 401);
        }

        $verificarPassword = Hash::check($password, $user->password);

        if (!$verificarPassword) {
            return response()->json([
                "mensagem" => 'email ou senha invalidos'
            ], 401);
        }

        return response()->json([
            "mensagem" => "Login com sucesso"
        ]);
    }
    public function buscarTodos()
    {
        $data = User::all();
        if ($data->isEmpty()) {
            return response()->json([
                "mensagem" => "nenhum Usuario encontrado"
            ]);
        }

        return response()->json([
            "mensagem" => "Lista de usuarios",
            "resposta" => $data
        ]);
    }

    public function buscarUm(string $id)
    {
        try {
            $data = User::query()->findOrFail($id);
            return response()->json([
                "mensagem" => "Usuario encontrado",
                "resposta" => $data,
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                "mensagem" => "Usuario não encontrado"
            ], 404);
        }
    }

    public function atualizarUm(AtualizarUserRequest $req, string $id)
    {
        try {
            $body = $req->validated();

            $data = User::query()->findOrFail($id);

            foreach ($body as $campo => $valor) {
                if ($campo === "password") {
                    $data[$campo] = Hash::make($valor);
                } else {
                    $data[$campo] = $valor;
                }
            }

            $atualizar = $data->save();

            return $atualizar;
        } catch (ModelNotFoundException $e) {
            return response()->json([
                "mensagem" => "Usuario não encontrado"
            ], 404);
        }
    }

    public function deletarUm(string $id)
    {
        $data = User::query()->find($id);
        if ($data == null) {
            return response()->json([
                "mensagem" => "Nenhum usuario encontrado"
            ], 404);
        }

        $apagar = $data->delete();

        return $apagar;
    }
}

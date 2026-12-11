<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function inicio() {
        return response()->json([
            "message"=> "Mensagem em JSON"
        ]);
    }
}

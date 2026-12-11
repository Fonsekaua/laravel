<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AtualizarProdutoRequest extends CriarProdutoRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        foreach($rules as $campo => $regras) {
            $rules[$campo] = array_map(
                fn($regra) => $regra === "required" ? "sometimes" : $regra,
                $regras
            );
        }
        return $rules;
    }
}

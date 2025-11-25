<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarFavoritoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_externo' => 'required|string',
            'tipo' => 'required|string|in:pokemon',
            'nombre' => 'required|string',
            'datos' => 'required|array',
        ];
    }

    public function messages(): array
    {
        return [
            'id_externo.required' => 'El ID externo es obligatorio',
            'tipo.required' => 'El tipo es obligatorio',
            'tipo.in' => 'El tipo debe ser pokemon',
            'nombre.required' => 'El nombre es obligatorio',
            'datos.required' => 'Los datos son obligatorios',
            'datos.array' => 'Los datos deben ser un objeto valido',
        ];
    }
}

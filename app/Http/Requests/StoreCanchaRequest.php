<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCanchaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_complejo' => 'required|string|max:255',
            'precio_alquiler_hora' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_complejo.required' => 'El nombre del complejo/pista es obligatorio.',
            'precio_alquiler_hora.required' => 'El precio por hora es obligatorio.',
            'precio_alquiler_hora.numeric' => 'El precio debe ser un número válido.',
            'precio_alquiler_hora.min' => 'El precio no puede ser negativo.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMovimientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'tipo' => 'required|in:Ingreso,Egreso',
            'descripcion' => 'nullable|string|max:255',
            'monto' => 'required|numeric|min:0',
            'metodo_pago' => 'nullable|in:contado,cuota,transferencia,Efectivo,Transferencia,Otro',
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.in' => 'El tipo debe ser Ingreso o Egreso.',
            'monto.min' => 'El monto no puede ser negativo.',
            'metodo_pago.in' => 'El método de pago no es válido.',
        ];
    }
}

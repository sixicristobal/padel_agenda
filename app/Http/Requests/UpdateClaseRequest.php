<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'id_cancha' => 'required|integer|exists:canchas,id_cancha',
            'id_alumno' => 'required|integer|exists:alumnos,id_alumno',
        ];
    }

    public function messages(): array
    {
        return [
            'hora.date_format' => 'El formato de hora debe ser HH:MM.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'id_cancha' => 'required|integer|exists:canchas,id_cancha',
            'id_alumno' => 'required|integer|exists:alumnos,id_alumno',
        ];

        if ($this->boolean('recurrente')) {
            $tipoRec = $this->input('tipo_recurrencia', 'dias');

            if ($tipoRec === 'dias') {
                $rules['dias_semana'] = 'required|array|min:1';
                $rules['dias_semana.*'] = 'integer|between:1,6';

                if ($this->boolean('distintos_horarios')) {
                    $rules['horarios_dia'] = 'required|array|min:1';
                    $rules['horarios_dia.*'] = 'required|date_format:H:i';
                }
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha debe ser hoy o posterior.',
            'hora.date_format' => 'El formato de hora debe ser HH:MM.',
            'id_cancha.exists' => 'La cancha seleccionada no existe.',
            'id_alumno.exists' => 'El alumno seleccionado no existe.',
            'dias_semana.required' => 'Debe seleccionar al menos un día de la semana.',
            'dias_semana.*.between' => 'Los días de semana deben estar entre 1 (Lunes) y 6 (Sábado).',
        ];
    }
}

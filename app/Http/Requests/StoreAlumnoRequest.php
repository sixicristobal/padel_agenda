<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alumnoId = $this->route('alumno');

        return [
            'nombre' => 'required|string|max:255',
            'email' => $this->route('alumno')
                ? "nullable|email|unique:alumnos,email,{$alumnoId},id_alumno"
                : 'nullable|email|unique:alumnos,email',
            'telefono' => 'nullable|string|max:20',
            'estado' => 'nullable|in:Activo,Inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'email.email' => 'El correo electrónico no es válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'telefono.max' => 'El teléfono no puede exceder 20 caracteres.',
        ];
    }
}

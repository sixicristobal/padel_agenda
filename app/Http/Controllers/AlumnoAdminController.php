<?php

namespace App\Http\Controllers;

use App\Mail\CredencialesAlumno;
use App\Models\Alumno;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AlumnoAdminController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with('profesor')->orderBy('nombre')->get();
        return view('superadmin.alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        $profesores = Profesor::orderBy('nombre')->get();
        return view('superadmin.alumnos.create', compact('profesores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:alumnos,email|unique:users,email',
            'telefono' => 'nullable|string|max:20',
            'id_profesor' => 'required|exists:profesores,id_profesor',
        ]);

        $alumno = Alumno::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'id_profesor' => $request->id_profesor,
            'estado' => 'Activo',
        ]);

        // Crear usuario de acceso
        $tempPassword = Str::random(10);
        $user = User::create([
            'name' => $alumno->nombre,
            'email' => $alumno->email,
            'password' => Hash::make($tempPassword),
        ]);
        $user->assignRole('alumno');

        $msgExtra = '';
        try {
            Mail::to($alumno->email)->send(new CredencialesAlumno(
                $alumno->nombre,
                $alumno->email,
                $tempPassword
            ));
            $msgExtra = ' Se creó la cuenta de usuario y se enviaron las credenciales por email.';
        } catch (\Exception $e) {
            $msgExtra = " Se creó la cuenta de usuario (contraseña temporal: {$tempPassword}). No se pudo enviar el email.";
        }

        return redirect()->route('superadmin.alumnos.index')->with('status', 'Alumno creado correctamente.' . $msgExtra);
    }

    public function edit($id)
    {
        $alumno = Alumno::findOrFail($id);
        $profesores = Profesor::orderBy('nombre')->get();
        return view('superadmin.alumnos.edit', compact('alumno', 'profesores'));
    }

    public function update(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:alumnos,email,' . $id . ',id_alumno|unique:users,email,' . $alumno->id_alumno . ',id',
            'telefono' => 'nullable|string|max:20',
            'estado' => 'required|in:Activo,Inactivo',
            'id_profesor' => 'required|exists:profesores,id_profesor',
        ]);

        $alumno->update([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'estado' => $request->estado,
            'id_profesor' => $request->id_profesor,
        ]);

        // Actualizar usuario
        User::where('email', $alumno->email)->update(['name' => $request->nombre]);

        return redirect()->route('superadmin.alumnos.index')->with('status', 'Alumno actualizado correctamente.');
    }

    public function destroy($id)
    {
        $alumno = Alumno::findOrFail($id);
        // Eliminar usuario asociado
        User::where('email', $alumno->email)->delete();
        $alumno->delete();
        return redirect()->route('superadmin.alumnos.index')->with('status', 'Alumno eliminado correctamente.');
    }
}

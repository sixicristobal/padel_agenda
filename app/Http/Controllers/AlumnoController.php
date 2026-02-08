<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Clase;
use App\Models\Profesor;
use App\Models\User;
use App\Mail\CredencialesAlumno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AlumnoController extends Controller
{
    private function getProfesor()
    {
        return Profesor::where('email', Auth::user()->email)->first();
    }

    public function index()
    {
        $profesor = $this->getProfesor();
        $profesorId = $profesor ? $profesor->id_profesor : 0;
        $alumnos = Alumno::with('clases')->where('id_profesor', $profesorId)->orderBy('nombre')->get();
        return view('profesor.alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        return view('profesor.alumnos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|unique:alumnos,email|unique:users,email',
            'telefono' => 'nullable|string|max:20',
        ]);

        $profesor = $this->getProfesor();

        $alumno = Alumno::create([
            'nombre'      => $request->nombre,
            'email'       => $request->email,
            'telefono'    => $request->telefono,
            'id_profesor' => $profesor->id_profesor,
            'estado'      => 'Activo',
        ]);

        // Auto-crear usuario para el alumno
        $msgExtra = '';
        $tempPassword = Str::random(10);
        $user = User::create([
            'name'     => $alumno->nombre,
            'email'    => $alumno->email,
            'password' => Hash::make($tempPassword),
        ]);
        $user->assignRole('alumno');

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

        return redirect()->route('profesor.alumnos.index')->with('status', 'Alumno creado correctamente.' . $msgExtra);
    }

    public function edit($id)
    {
        $profesor = $this->getProfesor();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        return view('profesor.alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'estado'   => 'required|in:Activo,Inactivo',
        ]);

        $profesor = $this->getProfesor();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $alumno->update([
            'nombre'   => $request->nombre,
            'telefono' => $request->telefono,
            'estado'   => $request->estado,
        ]);

        return redirect()->route('profesor.alumnos.index')->with('status', 'Alumno actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesor = $this->getProfesor();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        // Verificar si tiene clases programadas
        $clasesActivas = $alumno->clases()->where('estado', 'Programada')->count();
        if ($clasesActivas > 0) {
            return redirect()->route('profesor.alumnos.index')
                ->with('error', "No se puede eliminar: el alumno tiene {$clasesActivas} clase(s) programada(s).");
        }

        $alumno->delete();

        return redirect()->route('profesor.alumnos.index')->with('status', 'Alumno eliminado correctamente.');
    }

    public function desactivar($id)
    {
        $profesor = $this->getProfesor();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        // Desactivar alumno
        $alumno->update(['estado' => 'Inactivo']);

        // Eliminar todas las clases futuras con estado "Programada"
        $eliminadas = Clase::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->where('estado', 'Programada')
            ->where('fecha_hora', '>=', now())
            ->delete();

        return redirect()->route('profesor.alumnos.index')
            ->with('status', "Alumno desactivado. Se eliminaron {$eliminadas} clase(s) programada(s). El historial se conserva.");
    }
}

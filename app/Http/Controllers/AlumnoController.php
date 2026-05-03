<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumnoRequest;
use App\Mail\CredencialesAlumno;
use App\Models\Alumno;
use App\Models\Clase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AlumnoController extends Controller
{
    use \App\Traits\HasProfesor;

    public function index()
    {
        $profesorId = $this->getProfesorId();
        $alumnos = Alumno::with('clases')->where('id_profesor', $profesorId)->orderBy('nombre')->get();

        return view('profesor.alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        return view('profesor.alumnos.create');
    }

    public function store(StoreAlumnoRequest $request)
    {
        $request->validate([
            'email' => 'unique:alumnos,email|unique:users,email',
        ]);

        $profesor = $this->getProfesor();

        $alumno = Alumno::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'id_profesor' => $profesor->id_profesor,
            'estado' => 'Activo',
        ]);

        $msgExtra = '';
        $tempPassword = Str::random(10);
        $user = User::create([
            'name' => $alumno->nombre,
            'email' => $alumno->email,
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

        return redirect()->route('profesor.alumnos.index')->with('status', 'Alumno creado correctamente.'.$msgExtra);
    }

    public function edit($id)
    {
        $profesorId = $this->getProfesorId();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        return view('profesor.alumnos.edit', compact('alumno'));
    }

    public function update(StoreAlumnoRequest $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:Activo,Inactivo',
        ]);

        $profesorId = $this->getProfesorId();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        $alumno->update([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'estado' => $request->estado,
        ]);

        return redirect()->route('profesor.alumnos.index')->with('status', 'Alumno actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesorId = $this->getProfesorId();
        $alumno = Alumno::where('id_alumno', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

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

        $alumno->update(['estado' => 'Inactivo']);

        $eliminadas = Clase::where('id_alumno', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->where('estado', 'Programada')
            ->where('fecha_hora', '>=', now())
            ->delete();

        return redirect()->route('profesor.alumnos.index')
            ->with('status', "Alumno desactivado. Se eliminaron {$eliminadas} clase(s) programada(s). El historial se conserva.");
    }
}

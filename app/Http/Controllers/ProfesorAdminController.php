<?php

namespace App\Http\Controllers;

use App\Mail\CredencialesProfesor;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProfesorAdminController extends Controller
{
    public function index()
    {
        $profesores = Profesor::all();
        return view('superadmin.profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('superadmin.profesores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:profesores,email|unique:users,email',
        ]);

        $profesor = Profesor::create($request->only('nombre', 'email'));

        // Crear usuario de acceso
        $tempPassword = Str::random(10);
        $user = User::create([
            'name' => $profesor->nombre,
            'email' => $profesor->email,
            'password' => Hash::make($tempPassword),
        ]);
        $user->assignRole('profesor');

        $msgExtra = '';
        try {
            Mail::to($profesor->email)->send(new CredencialesProfesor(
                $profesor->nombre,
                $profesor->email,
                $tempPassword
            ));
            $msgExtra = ' Se creó la cuenta de usuario y se enviaron las credenciales por email.';
        } catch (\Exception $e) {
            $msgExtra = " Se creó la cuenta de usuario (contraseña temporal: {$tempPassword}). No se pudo enviar el email.";
        }

        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor creado correctamente.' . $msgExtra);
    }

    public function edit($id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('superadmin.profesores.edit', compact('profesor'));
    }

    public function update(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:profesores,email,' . $id . ',id_profesor|unique:users,email,' . $profesor->id_profesor . ',id',
        ]);
        $profesor->update($request->only('nombre', 'email'));

        // Actualizar también en tabla users
        User::where('email', $profesor->email)->update(['name' => $request->nombre]);

        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor actualizado.');
    }

    public function destroy($id)
    {
        $profesor = Profesor::findOrFail($id);
        // Eliminar usuario asociado
        User::where('email', $profesor->email)->delete();
        $profesor->delete();
        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor eliminado.');
    }
}

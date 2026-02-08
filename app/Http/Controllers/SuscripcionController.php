<?php

namespace App\Http\Controllers;

use App\Models\Suscripcion;
use App\Models\Profesor;
use App\Models\User;
use App\Mail\CredencialesProfesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SuscripcionController extends Controller
{
    public function index()
    {
        $suscripciones = Suscripcion::with('profesor')->get();
        return view('superadmin.suscripciones.index', compact('suscripciones'));
    }

    public function create()
    {
        $profesores = Profesor::all();
        return view('superadmin.suscripciones.create', compact('profesores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_profesor' => 'required|exists:profesores,id_profesor',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'estado' => 'required',
            'monto' => 'required|numeric|min:0',
        ]);
        Suscripcion::create($request->all());

        // Auto-crear usuario para el profesor si no existe
        $profesor = Profesor::find($request->id_profesor);
        $msgExtra = '';

        if ($profesor && $profesor->email) {
            $existeUser = User::where('email', $profesor->email)->first();

            if (!$existeUser) {
                $tempPassword = Str::random(10);
                $user = User::create([
                    'name'     => $profesor->nombre,
                    'email'    => $profesor->email,
                    'password' => Hash::make($tempPassword),
                ]);
                $user->assignRole('profesor');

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
            }
        }

        return redirect()->route('superadmin.suscripciones.index')->with('status', 'Suscripción creada correctamente.' . $msgExtra);
    }

    public function edit($id)
    {
        $suscripcion = Suscripcion::findOrFail($id);
        $profesores = Profesor::all();
        return view('superadmin.suscripciones.edit', compact('suscripcion', 'profesores'));
    }

    public function update(Request $request, $id)
    {
        $suscripcion = Suscripcion::findOrFail($id);
        $request->validate([
            'id_profesor' => 'required|exists:profesores,id_profesor',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'estado' => 'required',
            'monto' => 'required|numeric|min:0',
        ]);
        $suscripcion->update($request->all());
        return redirect()->route('superadmin.suscripciones.index')->with('status', 'Suscripción actualizada.');
    }

    public function activas()
    {
        $suscripciones = Suscripcion::with('profesor')
            ->where('estado', 'Activa')
            ->get()
            ->map(function ($s) {
                return [
                    'id_suscripcion' => $s->id_suscripcion,
                    'profesor_nombre' => $s->profesor->nombre ?? '-',
                    'monto' => $s->monto,
                    'fecha_inicio' => $s->fecha_inicio,
                    'fecha_fin' => $s->fecha_fin,
                ];
            });

        return response()->json($suscripciones);
    }

    public function destroy($id)
    {
        $suscripcion = Suscripcion::findOrFail($id);
        $suscripcion->delete();
        return redirect()->route('superadmin.suscripciones.index')->with('status', 'Suscripción eliminada.');
    }
}

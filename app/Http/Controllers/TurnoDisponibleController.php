<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TurnoDisponible;
use App\Models\Profesor;

class TurnoDisponibleController extends Controller
{
    // Listar turnos del profesor
    public function index()
    {
        $profesor = Profesor::where('email', auth()->user()->email)->first();
        $turnos = $profesor ? TurnoDisponible::where('id_profesor', $profesor->id_profesor)->get() : collect([]);
        return view('profesor.turnos.index', compact('turnos'));
    }

    // Crear turno
    public function store(Request $request)
    {
        $request->validate([
            'dia_semana' => 'required|integer|min:0|max:6',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
        ]);
        $profesor = Profesor::where('email', auth()->user()->email)->first();
        TurnoDisponible::create([
            'id_profesor' => $profesor->id_profesor,
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
        ]);
        return redirect()->back()->with('success', 'Turno creado');
    }

    // Eliminar turno
    public function destroy($id)
    {
        TurnoDisponible::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Turno eliminado');
    }
}

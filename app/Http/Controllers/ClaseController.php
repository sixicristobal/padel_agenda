<?php

// app/Http/Controllers/ClaseController.php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaseController extends Controller
{

public function index()
{
    $profesor = Profesor::where('email', Auth::user()->email)->first();
    $profesorId = $profesor ? $profesor->id_profesor : 0;
    $data = [
        'horas' => ["08:00", "09:00", "10:00", "11:00", "12:00", "17:00", "18:00", "19:00"],
        'canchas' => \App\Models\Cancha::all(),
        'alumnos' => \App\Models\Alumno::where('id_profesor', $profesorId)->get(),
        'clases' => \App\Models\Clase::where('id_profesor', $profesorId)
                                     ->whereDate('fecha_hora', today())
                                     ->get()
    ];

    return view('agenda.index', $data);
}


    // Registrar ausencia
    public function marcarAusencia($id)
    {
        $clase = Clase::findOrFail($id);
        $clase->update(['estado' => 'Ausente']);
        
        return redirect()->back()->with('info', 'Se ha registrado la ausencia.');
    }

    // Reprogramar: Cambia el estado de la actual y crea una nueva
    public function reprogramar(Request $request, $id)
    {
        $claseOriginal = Clase::findOrFail($id);
        $claseOriginal->update(['estado' => 'Reprogramada']);

        // Crear la nueva clase basada en la anterior
        Clase::create([
            'id_profesor' => $claseOriginal->id_profesor,
            'id_alumno' => $claseOriginal->id_alumno,
            'id_cancha' => $claseOriginal->id_cancha,
            'fecha_hora' => $request->nueva_fecha_hora,
            'duracion_minutos' => $claseOriginal->duracion_minutos,
            'estado' => 'Programada',
            'id_clase_referencia' => $claseOriginal->id_clase,
        ]);

        return redirect()->back()->with('success', 'Clase reprogramada correctamente.');
    }
}
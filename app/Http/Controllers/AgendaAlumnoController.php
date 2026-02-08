<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Clase;
use Illuminate\Support\Facades\Auth;

class AgendaAlumnoController extends Controller
{
    private function getAlumno()
    {
        return Alumno::where('email', Auth::user()->email)->first();
    }

    public function index()
    {
        $alumno = $this->getAlumno();

        $clases = $alumno
            ? Clase::with(['cancha', 'profesor'])
                ->where('id_alumno', $alumno->id_alumno)
                ->where('estado', 'Programada')
                ->where('fecha_hora', '>=', now())
                ->orderBy('fecha_hora', 'asc')
                ->get()
            : collect([]);

        $historial = $alumno
            ? Clase::with(['cancha', 'profesor'])
                ->where('id_alumno', $alumno->id_alumno)
                ->where(function ($q) {
                    $q->where('estado', '!=', 'Programada')
                      ->orWhere('fecha_hora', '<', now());
                })
                ->orderBy('fecha_hora', 'desc')
                ->limit(20)
                ->get()
            : collect([]);

        return view('alumno.agenda', compact('clases', 'historial'));
    }

    public function cancelar($id)
    {
        $alumno = $this->getAlumno();

        if (!$alumno) {
            abort(403);
        }

        $clase = Clase::where('id_clase', $id)
            ->where('id_alumno', $alumno->id_alumno)
            ->where('estado', 'Programada')
            ->firstOrFail();

        $clase->update(['estado' => 'Cancelada']);

        return redirect()->route('alumno.agenda')->with('status', 'Clase cancelada correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Alumno;
use App\Models\Cancha;
use App\Models\Profesor;
use Illuminate\Http\Request;

class AgendaProfesorController extends Controller
{
    private function getProfesor()
    {
        return Profesor::where('email', auth()->user()->email)->first();
    }

    public function index(Request $request)
    {
        $profesor = $this->getProfesor();
        $profesorId = $profesor ? $profesor->id_profesor : 0;

        // Si es petición AJAX, devolver JSON para FullCalendar
        if ($request->ajax() || $request->wantsJson()) {
            $clases = Clase::with(['alumno', 'cancha'])
                ->where('id_profesor', $profesorId)
                ->get()
                ->map(function ($clase) {
                    $estado = strtolower($clase->estado ?? 'programada');
                    $colores = [
                        'programada' => '#00e676',
                        'completada' => '#2196f3',
                        'ausente'    => '#ff5722',
                        'reprogramada' => '#ff9800',
                        'cancelada'  => '#9e9e9e',
                    ];

                    return [
                        'id'    => $clase->id_clase,
                        'title' => ($clase->alumno->nombre ?? 'Sin alumno') . ' - ' . ($clase->cancha->nombre_complejo ?? 'Sin pista'),
                        'start' => $clase->fecha_hora->toIso8601String(),
                        'end'   => $clase->fecha_hora->copy()->addMinutes($clase->duracion_minutos ?? 60)->toIso8601String(),
                        'color' => $colores[$estado] ?? '#00e676',
                        'extendedProps' => [
                            'alumno'  => $clase->alumno->nombre ?? '',
                            'cancha'  => $clase->cancha->nombre_complejo ?? '',
                            'estado'  => $clase->estado,
                        ],
                    ];
                });

            return response()->json($clases);
        }

        // Vista normal con tabla
        $clases = Clase::with(['alumno', 'cancha'])
            ->where('id_profesor', $profesorId)
            ->orderBy('fecha_hora', 'desc')
            ->get();

        return view('profesor.agenda', compact('clases'));
    }

    public function create(Request $request)
    {
        $profesor = $this->getProfesor();
        $alumnos = $profesor ? Alumno::where('id_profesor', $profesor->id_profesor)->get() : collect([]);
        $canchas = Cancha::where('id_profesor', $profesor->id_profesor)->get();
        $fechaPreseleccionada = $request->query('date', '');
        $canchaDefault = $profesor ? $profesor->id_cancha_default : null;

        return view('profesor.clases.create', compact('alumnos', 'canchas', 'fechaPreseleccionada', 'canchaDefault'));
    }

    public function store(Request $request)
    {
        $rules = [
            'fecha'     => 'required|date',
            'hora'      => 'required',
            'id_cancha' => 'required|integer|exists:canchas,id_cancha',
            'id_alumno' => 'required|integer|exists:alumnos,id_alumno',
        ];

        // Validación extra si es recurrente
        if ($request->recurrente) {
            $tipoRec = $request->tipo_recurrencia ?? 'dias';
            if ($tipoRec === 'dias') {
                $rules['dias_semana']   = 'required|array|min:1';
                $rules['dias_semana.*'] = 'integer|between:1,6'; // 1=Lun..6=Sáb
                // Si tiene distintos horarios, filtrar vacios y validar solo dias seleccionados
                if ($request->distintos_horarios) {
                    $horariosFiltrados = array_filter($request->horarios_dia ?? [], function ($v) {
                        return $v !== null && $v !== '';
                    });
                    $request->merge(['horarios_dia' => $horariosFiltrados]);
                    $rules['horarios_dia']   = 'required|array|min:1';
                    $rules['horarios_dia.*'] = 'required';
                }
            }
            // tipo 'semanal' no necesita dias_semana, se auto-detecta
        }

        $request->validate($rules);

        $profesor = $this->getProfesor();
        $hora = $request->hora;
        $idCancha = $request->id_cancha;
        $idAlumno = $request->id_alumno;
        $profesorId = $profesor->id_profesor;

        // Mapeo de horarios por día (si distintos_horarios activo)
        $horariosPorDia = $request->distintos_horarios ? ($request->horarios_dia ?? []) : [];

        // Modo recurrente
        if ($request->recurrente) {
            $fechaInicio = \Carbon\Carbon::parse($request->fecha);
            $finMes = $fechaInicio->copy()->endOfMonth();
            $tipoRec = $request->tipo_recurrencia ?? 'dias';

            if ($tipoRec === 'semanal') {
                // Mismo día y hora semanal: auto-detectar día de la fecha
                $diasSeleccionados = [$fechaInicio->dayOfWeekIso]; // ej: 3 = Miércoles
            } else {
                $diasSeleccionados = $request->dias_semana; // [1=Lun, 2=Mar, 3=Mié, 4=Jue, 5=Vie, 6=Sáb]
            }

            $creadas = 0;
            $conflictos = 0;

            // Recorrer desde fecha de inicio hasta fin de mes
            $cursor = $fechaInicio->copy();
            while ($cursor->lte($finMes)) {
                $diaSemana = $cursor->dayOfWeekIso; // 1=Lun..7=Dom

                if (in_array($diaSemana, $diasSeleccionados)) {
                    // Usar hora específica del día si distintos_horarios, sino la hora general
                    $horaDelDia = !empty($horariosPorDia[$diaSemana]) ? $horariosPorDia[$diaSemana] : $hora;
                    $fechaHora = $cursor->format('Y-m-d') . ' ' . $horaDelDia;

                    $existe = Clase::where('id_cancha', $idCancha)
                        ->where('fecha_hora', $fechaHora)
                        ->exists();

                    if (!$existe) {
                        Clase::create([
                            'id_profesor'      => $profesorId,
                            'id_alumno'        => $idAlumno,
                            'id_cancha'        => $idCancha,
                            'fecha_hora'       => $fechaHora,
                            'duracion_minutos' => 60,
                            'estado'           => 'Programada',
                        ]);
                        $creadas++;
                    } else {
                        $conflictos++;
                    }
                }

                $cursor->addDay();
            }

            $msg = "Se crearon {$creadas} clase(s) recurrente(s).";
            if ($conflictos > 0) {
                $msg .= " {$conflictos} horario(s) ya estaban ocupados y fueron omitidos.";
            }

            return redirect()->route('profesor.clases.index')->with('status', $msg);
        }

        // Modo normal: una sola clase
        $fechaHora = $request->fecha . ' ' . $hora;

        $existe = Clase::where('id_cancha', $idCancha)
            ->where('fecha_hora', $fechaHora)
            ->exists();

        if ($existe) {
            return redirect()->back()->withInput()->with('error', 'La pista no está disponible en ese horario.');
        }

        Clase::create([
            'id_profesor'      => $profesorId,
            'id_alumno'        => $idAlumno,
            'id_cancha'        => $idCancha,
            'fecha_hora'       => $fechaHora,
            'duracion_minutos' => 60,
            'estado'           => 'Programada',
        ]);

        return redirect()->route('profesor.clases.index')->with('status', 'Clase creada correctamente.');
    }

    public function edit($id)
    {
        $profesor = $this->getProfesor();
        $clase = Clase::where('id_clase', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $alumnos = Alumno::where('id_profesor', $profesor->id_profesor)->get();
        $canchas = Cancha::where('id_profesor', $profesor->id_profesor)->get();

        return view('profesor.clases.edit', compact('clase', 'alumnos', 'canchas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha'     => 'required|date',
            'hora'      => 'required',
            'id_cancha' => 'required|integer|exists:canchas,id_cancha',
            'id_alumno' => 'required|integer|exists:alumnos,id_alumno',
        ]);

        $profesor = $this->getProfesor();
        $clase = Clase::where('id_clase', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $fechaHora = $request->fecha . ' ' . $request->hora;

        $existe = Clase::where('id_cancha', $request->id_cancha)
            ->where('fecha_hora', $fechaHora)
            ->where('id_clase', '!=', $id)
            ->exists();

        if ($existe) {
            return redirect()->back()->withInput()->with('error', 'La pista no está disponible en ese horario.');
        }

        $clase->update([
            'id_alumno'  => $request->id_alumno,
            'id_cancha'  => $request->id_cancha,
            'fecha_hora' => $fechaHora,
        ]);

        return redirect()->route('profesor.clases.index')->with('status', 'Clase actualizada correctamente.');
    }

    public function destroy($id)
    {
        $profesor = $this->getProfesor();
        $clase = Clase::where('id_clase', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $clase->delete();

        // Si es AJAX (desde el calendario), devolver JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('profesor.clases.index')->with('status', 'Clase eliminada correctamente.');
    }
}

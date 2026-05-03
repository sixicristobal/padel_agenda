<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\PagoAlumno;
use Illuminate\Http\Request;

class PagoAlumnoController extends Controller
{
    use \App\Traits\HasProfesor;

    public function index(Request $request)
    {
        $profesorId = $this->getProfesorId();

        $pagos = PagoAlumno::with(['clase.alumno', 'clase.profesor'])
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->orderBy('fecha_pago', 'desc')
            ->paginate(15);

        return view('profesor.pagos.index', compact('pagos'));
    }

    public function create()
    {
        $profesorId = $this->getProfesorId();

        $clasesSinPagar = Clase::with('alumno')
            ->where('id_profesor', $profesorId)
            ->where('estado', 'Completada')
            ->whereDoesntHave('pagoAlumno')
            ->get();

        return view('profesor.pagos.create', compact('clasesSinPagar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_clase' => 'required|integer|exists:clases,id_clase',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required|in:Efectivo,Transferencia,Otro',
        ]);

        PagoAlumno::create([
            'id_clase' => $request->id_clase,
            'monto' => $request->monto,
            'fecha_pago' => $request->fecha_pago,
            'metodo_pago' => $request->metodo_pago,
        ]);

        return redirect()->route('profesor.pagos.index')->with('status', 'Pago registrado correctamente.');
    }

    public function edit($id)
    {
        $profesorId = $this->getProfesorId();

        $pago = PagoAlumno::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        return view('profesor.pagos.edit', compact('pago'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required|in:Efectivo,Transferencia,Otro',
        ]);

        $profesorId = $this->getProfesorId();

        $pago = PagoAlumno::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        $pago->update([
            'monto' => $request->monto,
            'fecha_pago' => $request->fecha_pago,
            'metodo_pago' => $request->metodo_pago,
        ]);

        return redirect()->route('profesor.pagos.index')->with('status', 'Pago actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesorId = $this->getProfesorId();

        $pago = PagoAlumno::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        $pago->delete();

        return redirect()->route('profesor.pagos.index')->with('status', 'Pago eliminado correctamente.');
    }
}

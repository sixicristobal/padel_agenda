<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovimientoProfesorController extends Controller
{
    private function getProfesor()
    {
        return Profesor::where('email', Auth::user()->email)->first();
    }

    public function index(Request $request)
    {
        $profesor = $this->getProfesor();
        $profesorId = $profesor ? $profesor->id_profesor : 0;

        $query = Movimiento::where('id_profesor', $profesorId);

        // Filtro por tipo
        if ($request->filled('tipo') && in_array($request->tipo, ['Ingreso', 'Egreso'])) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por mes
        if ($request->filled('mes')) {
            $query->whereMonth('fecha', date('m', strtotime($request->mes)))
                  ->whereYear('fecha', date('Y', strtotime($request->mes)));
        }

        $movimientos = $query->orderBy('fecha', 'desc')->get();

        // Totales
        $totalIngresos = Movimiento::where('id_profesor', $profesorId)->where('tipo', 'Ingreso')->sum('monto');
        $totalEgresos = Movimiento::where('id_profesor', $profesorId)->where('tipo', 'Egreso')->sum('monto');
        $balance = $totalIngresos - $totalEgresos;

        return view('profesor.movimientos.index', compact('movimientos', 'totalIngresos', 'totalEgresos', 'balance'));
    }

    public function create()
    {
        return view('profesor.movimientos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha'       => 'required|date',
            'tipo'        => 'required|in:Ingreso,Egreso',
            'descripcion' => 'nullable|string|max:255',
            'monto'       => 'required|numeric|min:0.01',
            'metodo_pago' => 'nullable|in:contado,cuota,transferencia',
        ]);

        $profesor = $this->getProfesor();

        Movimiento::create([
            'fecha'        => $request->fecha,
            'tipo'         => $request->tipo,
            'descripcion'  => $request->descripcion,
            'monto'        => $request->monto,
            'metodo_pago'  => $request->metodo_pago,
            'id_profesor'  => $profesor->id_profesor,
        ]);

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento registrado correctamente.');
    }

    public function edit($id)
    {
        $profesor = $this->getProfesor();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        return view('profesor.movimientos.edit', compact('movimiento'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha'       => 'required|date',
            'tipo'        => 'required|in:Ingreso,Egreso',
            'descripcion' => 'nullable|string|max:255',
            'monto'       => 'required|numeric|min:0.01',
            'metodo_pago' => 'nullable|in:contado,cuota,transferencia',
        ]);

        $profesor = $this->getProfesor();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $movimiento->update([
            'fecha'       => $request->fecha,
            'tipo'        => $request->tipo,
            'descripcion' => $request->descripcion,
            'monto'       => $request->monto,
            'metodo_pago' => $request->metodo_pago,
        ]);

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesor = $this->getProfesor();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $movimiento->delete();

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento eliminado correctamente.');
    }
}

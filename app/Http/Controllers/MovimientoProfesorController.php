<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovimientoRequest;
use App\Models\Movimiento;
use Illuminate\Http\Request;

class MovimientoProfesorController extends Controller
{
    use \App\Traits\HasProfesor;

    public function index(Request $request)
    {
        $profesorId = $this->getProfesorId();

        $query = Movimiento::where('id_profesor', $profesorId);

        if ($request->filled('tipo') && in_array($request->tipo, ['Ingreso', 'Egreso'])) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('mes')) {
            $query->whereMonth('fecha', date('m', strtotime($request->mes)))
                ->whereYear('fecha', date('Y', strtotime($request->mes)));
        }

        $movimientos = $query->orderBy('fecha', 'desc')->get();

        $totalIngresos = Movimiento::where('id_profesor', $profesorId)->where('tipo', 'Ingreso')->sum('monto');
        $totalEgresos = Movimiento::where('id_profesor', $profesorId)->where('tipo', 'Egreso')->sum('monto');
        $balance = $totalIngresos - $totalEgresos;

        return view('profesor.movimientos.index', compact('movimientos', 'totalIngresos', 'totalEgresos', 'balance'));
    }

    public function create()
    {
        return view('profesor.movimientos.create');
    }

    public function store(StoreMovimientoRequest $request)
    {
        Movimiento::create([
            'fecha' => $request->fecha,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'metodo_pago' => $request->metodo_pago,
            'id_profesor' => $this->getProfesorId(),
        ]);

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento registrado correctamente.');
    }

    public function edit($id)
    {
        $profesorId = $this->getProfesorId();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        return view('profesor.movimientos.edit', compact('movimiento'));
    }

    public function update(StoreMovimientoRequest $request, $id)
    {
        $profesorId = $this->getProfesorId();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        $movimiento->update([
            'fecha' => $request->fecha,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'metodo_pago' => $request->metodo_pago,
        ]);

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesorId = $this->getProfesorId();
        $movimiento = Movimiento::where('id_movimiento', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        $movimiento->delete();

        return redirect()->route('profesor.movimientos.index')->with('status', 'Movimiento eliminado correctamente.');
    }
}

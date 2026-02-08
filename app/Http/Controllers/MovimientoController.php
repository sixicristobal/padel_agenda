<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Suscripcion;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento::orderBy('fecha', 'desc')->get();
        return view('superadmin.movimientos.index', compact('movimientos'));
    }

    public function create()
    {
        return view('superadmin.movimientos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|in:Ingreso,Egreso',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0',
        ]);
        Movimiento::create($request->all());
        return redirect()->route('superadmin.movimientos.index')->with('status', 'Movimiento registrado correctamente.');
    }

    public function edit($id)
    {
        $movimiento = Movimiento::findOrFail($id);
        return view('superadmin.movimientos.edit', compact('movimiento'));
    }

    public function update(Request $request, $id)
    {
        $movimiento = Movimiento::findOrFail($id);
        $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|in:Ingreso,Egreso',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0',
        ]);
        $movimiento->update($request->all());
        return redirect()->route('superadmin.movimientos.index')->with('status', 'Movimiento actualizado.');
    }

    public function pagoSuscripcion(Request $request)
    {
        $request->validate([
            'id_suscripcion' => 'required|exists:suscripciones,id_suscripcion',
            'metodo_pago' => 'required|in:contado,cuota',
            'monto' => 'required|numeric|min:1',
        ]);

        $suscripcion = Suscripcion::with('profesor')->findOrFail($request->id_suscripcion);
        $profesorNombre = $suscripcion->profesor->nombre ?? 'Profesor';
        $metodo = $request->metodo_pago === 'contado' ? 'Contado' : 'Cuota';

        Movimiento::create([
            'fecha' => now()->toDateString(),
            'tipo' => 'Ingreso',
            'descripcion' => "Pago suscripción ({$metodo}) - {$profesorNombre}",
            'monto' => $request->monto,
            'id_suscripcion' => $request->id_suscripcion,
            'metodo_pago' => $request->metodo_pago,
        ]);

        return response()->json(['success' => true, 'message' => 'Pago registrado correctamente.']);
    }

    public function destroy($id)
    {
        $movimiento = Movimiento::findOrFail($id);
        $movimiento->delete();
        return redirect()->route('superadmin.movimientos.index')->with('status', 'Movimiento eliminado.');
    }
}

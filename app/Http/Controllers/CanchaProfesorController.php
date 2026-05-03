<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCanchaRequest;
use App\Models\Cancha;

class CanchaProfesorController extends Controller
{
    use \App\Traits\HasProfesor;

    public function index()
    {
        $profesorId = $this->getProfesorId();
        $canchas = Cancha::where('id_profesor', $profesorId)
            ->orderBy('nombre_complejo')
            ->get();

        return view('profesor.canchas.index', compact('canchas'));
    }

    public function store(StoreCanchaRequest $request)
    {
        Cancha::create([
            'nombre_complejo' => $request->nombre_complejo,
            'precio_alquiler_hora' => $request->precio_alquiler_hora,
            'id_profesor' => $this->getProfesorId(),
        ]);

        return redirect()->route('profesor.canchas.index')->with('status', 'Pista creada correctamente.');
    }

    public function edit($id)
    {
        $profesorId = $this->getProfesorId();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        return view('profesor.canchas.edit', compact('cancha'));
    }

    public function update(StoreCanchaRequest $request, $id)
    {
        $profesorId = $this->getProfesorId();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        $cancha->update([
            'nombre_complejo' => $request->nombre_complejo,
            'precio_alquiler_hora' => $request->precio_alquiler_hora,
        ]);

        return redirect()->route('profesor.canchas.index')->with('status', 'Pista actualizada correctamente.');
    }

    public function destroy($id)
    {
        $profesorId = $this->getProfesorId();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesorId)
            ->firstOrFail();

        $clasesActivas = $cancha->clases()->where('estado', 'Programada')->count();
        if ($clasesActivas > 0) {
            return redirect()->route('profesor.canchas.index')
                ->with('error', "No se puede eliminar: la pista tiene {$clasesActivas} clase(s) programada(s).");
        }

        $cancha->delete();

        return redirect()->route('profesor.canchas.index')->with('status', 'Pista eliminada correctamente.');
    }
}

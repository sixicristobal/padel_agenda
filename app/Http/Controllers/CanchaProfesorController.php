<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CanchaProfesorController extends Controller
{
    private function getProfesor()
    {
        return Profesor::where('email', Auth::user()->email)->first();
    }

    public function index()
    {
        $profesor = $this->getProfesor();
        $canchas = Cancha::where('id_profesor', $profesor->id_profesor)
            ->orderBy('nombre_complejo')
            ->get();

        return view('profesor.canchas.index', compact('canchas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_complejo'    => 'required|string|max:255',
            'precio_alquiler_hora' => 'required|numeric|min:0',
        ]);

        $profesor = $this->getProfesor();

        Cancha::create([
            'nombre_complejo'      => $request->nombre_complejo,
            'precio_alquiler_hora' => $request->precio_alquiler_hora,
            'id_profesor'          => $profesor->id_profesor,
        ]);

        return redirect()->route('profesor.canchas.index')->with('status', 'Pista creada correctamente.');
    }

    public function edit($id)
    {
        $profesor = $this->getProfesor();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        return view('profesor.canchas.edit', compact('cancha'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_complejo'      => 'required|string|max:255',
            'precio_alquiler_hora' => 'required|numeric|min:0',
        ]);

        $profesor = $this->getProfesor();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesor->id_profesor)
            ->firstOrFail();

        $cancha->update([
            'nombre_complejo'      => $request->nombre_complejo,
            'precio_alquiler_hora' => $request->precio_alquiler_hora,
        ]);

        return redirect()->route('profesor.canchas.index')->with('status', 'Pista actualizada correctamente.');
    }

    public function destroy($id)
    {
        $profesor = $this->getProfesor();
        $cancha = Cancha::where('id_cancha', $id)
            ->where('id_profesor', $profesor->id_profesor)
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

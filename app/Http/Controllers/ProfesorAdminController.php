<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorAdminController extends Controller
{
    public function index()
    {
        $profesores = Profesor::all();
        return view('superadmin.profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('superadmin.profesores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:profesores,email',
        ]);
        Profesor::create($request->only('nombre', 'email'));
        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor creado correctamente.');
    }

    public function edit($id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('superadmin.profesores.edit', compact('profesor'));
    }

    public function update(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:profesores,email,' . $id . ',id_profesor',
        ]);
        $profesor->update($request->only('nombre', 'email'));
        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor actualizado.');
    }

    public function destroy($id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->delete();
        return redirect()->route('superadmin.profesores.index')->with('status', 'Profesor eliminado.');
    }
}

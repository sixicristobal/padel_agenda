<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\PagoCancha;
use Illuminate\Http\Request;

class PagoCanchaController extends Controller
{
    use \App\Traits\HasProfesor;

    public function index(Request $request)
    {
        $profesorId = $this->getProfesorId();

        $pagos = PagoCancha::with(['clase.cancha'])
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalRecaudado = $pagos->where('pagado', true)->sum('monto_alquiler');

        return view('profesor.pagos-cancha.index', compact('pagos', 'totalRecaudado'));
    }

    public function create()
    {
        $profesorId = $this->getProfesorId();

        $clasesSinPagoCancha = Clase::with(['cancha', 'profesor'])
            ->where('id_profesor', $profesorId)
            ->whereDoesntHave('pagoCancha')
            ->get();

        return view('profesor.pagos-cancha.create', compact('clasesSinPagoCancha'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_clase' => 'required|integer|exists:clases,id_clase',
            'monto_alquiler' => 'required|numeric|min:0',
            'pagado' => 'boolean',
        ]);

        PagoCancha::create([
            'id_clase' => $request->id_clase,
            'monto_alquiler' => $request->monto_alquiler,
            'pagado' => $request->boolean('pagado'),
        ]);

        return redirect()->route('profesor.pagos-cancha.index')->with('status', 'Pago de cancha registrado correctamente.');
    }

    public function edit($id)
    {
        $profesorId = $this->getProfesorId();

        $pago = PagoCancha::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        return view('profesor.pagos-cancha.edit', compact('pago'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'monto_alquiler' => 'required|numeric|min:0',
            'pagado' => 'boolean',
        ]);

        $profesorId = $this->getProfesorId();

        $pago = PagoCancha::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        $pago->update([
            'monto_alquiler' => $request->monto_alquiler,
            'pagado' => $request->boolean('pagado'),
        ]);

        return redirect()->route('profesor.pagos-cancha.index')->with('status', 'Pago de cancha actualizado correctamente.');
    }

    public function destroy($id)
    {
        $profesorId = $this->getProfesorId();

        $pago = PagoCancha::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        $pago->delete();

        return redirect()->route('profesor.pagos-cancha.index')->with('status', 'Pago de cancha eliminado correctamente.');
    }

    public function marcarPagado($id)
    {
        $profesorId = $this->getProfesorId();

        $pago = PagoCancha::with('clase')
            ->whereHas('clase', function ($query) use ($profesorId) {
                $query->where('id_profesor', $profesorId);
            })
            ->findOrFail($id);

        $pago->update(['pagado' => true]);

        return redirect()->back()->with('status', 'Pago marcado como pagado.');
    }
}

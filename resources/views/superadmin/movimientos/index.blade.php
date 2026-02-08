@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Ingresos y Egresos</h3>
        <p class="text-muted">Movimientos financieros del sistema</p>
    </div>
    <div class="col-auto d-flex gap-2">
        <button type="button" class="btn btn-success" id="btnPagoSuscripcion"><i class="bi bi-credit-card me-2"></i>Pago Suscripción</button>
        <a href="{{ route('superadmin.movimientos.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Nuevo Movimiento</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Monto</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($movimientos as $movimiento)
                <tr>
                    <td>{{ $movimiento->id_movimiento }}</td>
                    <td>{{ $movimiento->fecha }}</td>
                    <td>
                        <span class="badge bg-{{ $movimiento->tipo == 'Ingreso' ? 'success' : 'danger' }}">
                            {{ $movimiento->tipo }}
                        </span>
                    </td>
                    <td>{{ $movimiento->descripcion }}</td>
                    <td>₲ {{ number_format($movimiento->monto, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('superadmin.movimientos.edit', $movimiento->id_movimiento) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('superadmin.movimientos.destroy', $movimiento->id_movimiento) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar movimiento?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('btnPagoSuscripcion').addEventListener('click', async function() {
    // Paso 1: Fetch suscripciones activas
    let suscripciones;
    try {
        const res = await fetch("{{ route('superadmin.suscripciones.activas') }}");
        suscripciones = await res.json();
    } catch(e) {
        Swal.fire('Error', 'No se pudieron cargar las suscripciones.', 'error');
        return;
    }

    if (!suscripciones.length) {
        Swal.fire('Sin suscripciones', 'No hay suscripciones activas.', 'info');
        return;
    }

    // Construir opciones del select
    const opciones = {};
    suscripciones.forEach(s => {
        opciones[s.id_suscripcion] = s.profesor_nombre + ' — ₲ ' + Number(s.monto).toLocaleString('es-PY');
    });

    // Paso 1: Seleccionar suscripción
    const { value: idSuscripcion } = await Swal.fire({
        title: 'Seleccionar Suscripción',
        input: 'select',
        inputOptions: opciones,
        inputPlaceholder: 'Elegir suscripción...',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Siguiente',
        confirmButtonColor: '#00e676',
        inputValidator: (value) => {
            if (!value) return 'Debe seleccionar una suscripción';
        }
    });

    if (!idSuscripcion) return;

    // Paso 2: Buscar la suscripción seleccionada y mostrar detalle
    const sus = suscripciones.find(s => s.id_suscripcion == idSuscripcion);

    // Calcular meses y cuota
    let meses = 1;
    let cuotaMensual = sus.monto;
    if (sus.fecha_fin) {
        const inicio = new Date(sus.fecha_inicio);
        const fin = new Date(sus.fecha_fin);
        meses = (fin.getFullYear() - inicio.getFullYear()) * 12 + (fin.getMonth() - inicio.getMonth());
        if (meses < 1) meses = 1;
        cuotaMensual = Math.ceil(sus.monto / meses);
    }

    const formatGs = (n) => '₲ ' + Number(n).toLocaleString('es-PY');

    // Paso 3: Mostrar detalle y elegir método de pago
    const resultado = await Swal.fire({
        title: 'Detalle de Suscripción',
        html: `
            <div class="text-start">
                <p><strong>Profesor:</strong> ${sus.profesor_nombre}</p>
                <p><strong>Monto Total:</strong> ${formatGs(sus.monto)}</p>
                <p><strong>Período:</strong> ${sus.fecha_inicio} → ${sus.fecha_fin || 'Sin fecha fin'}</p>
                <p><strong>Meses:</strong> ${meses}</p>
                <p><strong>Cuota Mensual:</strong> ${formatGs(cuotaMensual)}</p>
            </div>
            <hr>
            <p class="fw-bold">¿Cómo desea registrar el pago?</p>
        `,
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonText: '<i class="bi bi-cash-stack me-1"></i> Contado (' + formatGs(sus.monto) + ')',
        denyButtonText: '<i class="bi bi-calendar-check me-1"></i> Cuota (' + formatGs(cuotaMensual) + ')',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#00e676',
        denyButtonColor: '#0d6efd',
    });

    let metodo, montoPago;
    if (resultado.isConfirmed) {
        metodo = 'contado';
        montoPago = sus.monto;
    } else if (resultado.isDenied) {
        metodo = 'cuota';
        montoPago = cuotaMensual;
    } else {
        return;
    }

    // Paso 4: POST para registrar pago
    try {
        const response = await fetch("{{ route('superadmin.movimientos.pago-suscripcion') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id_suscripcion: idSuscripcion,
                metodo_pago: metodo,
                monto: montoPago
            })
        });

        const data = await response.json();

        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Pago Registrado',
                text: data.message,
                confirmButtonColor: '#00e676'
            });
            location.reload();
        } else {
            Swal.fire('Error', 'No se pudo registrar el pago.', 'error');
        }
    } catch(e) {
        Swal.fire('Error', 'Error al procesar el pago.', 'error');
    }
});
</script>
@endsection

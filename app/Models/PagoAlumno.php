<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoAlumno extends Model
{
    use HasFactory;

    protected $table = 'pagos_alumnos';
    protected $primaryKey = 'id_pago_alumno';
    public $timestamps = true;

    protected $fillable = [
        'id_clase',
        'monto',
        'fecha_pago',
        'metodo_pago',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_pago' => 'date',
    ];

    // Relación con clase
    public function clase()
    {
        return $this->belongsTo(Clase::class, 'id_clase', 'id_clase');
    }
}
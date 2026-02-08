<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoCancha extends Model
{
    use HasFactory;

    protected $table = 'pagos_cancha';
    protected $primaryKey = 'id_pago_cancha';
    public $timestamps = true;

    protected $fillable = [
        'id_clase',
        'monto_alquiler',
        'pagado',
    ];

    protected $casts = [
        'monto_alquiler' => 'decimal:2',
        'pagado' => 'boolean',
    ];

    // Relación con clase
    public function clase()
    {
        return $this->belongsTo(Clase::class, 'id_clase', 'id_clase');
    }
}
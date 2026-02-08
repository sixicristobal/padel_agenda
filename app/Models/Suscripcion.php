<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suscripcion extends Model
{
    use HasFactory;

    protected $table = 'suscripciones';
    protected $primaryKey = 'id_suscripcion';
    public $timestamps = true;

    protected $fillable = [
        'id_profesor',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'monto',
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor', 'id_profesor');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class, 'id_suscripcion', 'id_suscripcion');
    }
}

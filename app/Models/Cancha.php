<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    use HasFactory;

    protected $table = 'canchas';
    protected $primaryKey = 'id_cancha';
    public $timestamps = true;

    protected $fillable = [
        'nombre_complejo',
        'precio_alquiler_hora',
        'id_profesor',
    ];

    protected $casts = [
        'precio_alquiler_hora' => 'decimal:2',
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor', 'id_profesor');
    }

    // Relación con clases
    public function clases()
    {
        return $this->hasMany(Clase::class, 'id_cancha', 'id_cancha');
    }

    // Relación con pagos de cancha
    public function pagosCancha()
    {
        return $this->hasManyThrough(PagoCancha::class, Clase::class, 'id_cancha', 'id_clase', 'id_cancha', 'id_clase');
    }
}
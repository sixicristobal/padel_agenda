<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TurnoDisponible extends Model
{
    use HasFactory;

    protected $table = 'turnos_disponibles';

    protected $primaryKey = 'id_turno';

    public $timestamps = true;

    protected $fillable = [
        'id_profesor',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
    ];

    protected $casts = [
        'dia_semana' => 'integer',
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor', 'id_profesor');
    }
}

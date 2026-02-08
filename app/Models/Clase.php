<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    use HasFactory;

    protected $table = 'clases';
    protected $primaryKey = 'id_clase';
    public $timestamps = true;

    protected $fillable = [
        'id_profesor',
        'id_alumno',
        'id_cancha',
        'fecha_hora',
        'duracion_minutos',
        'estado',
        'id_clase_referencia',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'estado' => 'string',
        'id_clase_referencia' => 'integer',
    ];

    // Relación con profesor
    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor', 'id_profesor');
    }

    // Relación con alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno', 'id_alumno');
    }

    // Relación con cancha
    public function cancha()
    {
        return $this->belongsTo(Cancha::class, 'id_cancha', 'id_cancha');
    }

    // Relación con clase de referencia (reprogramaciones)
    public function claseReferencia()
    {
        return $this->belongsTo(Clase::class, 'id_clase_referencia', 'id_clase');
    }

    // Relación con clases reprogramadas
    public function clasesReprogramadas()
    {
        return $this->hasMany(Clase::class, 'id_clase_referencia', 'id_clase');
    }

    // Relación con pago de alumno
    public function pagoAlumno()
    {
        return $this->hasOne(PagoAlumno::class, 'id_clase', 'id_clase');
    }

    // Relación con pago de cancha
    public function pagoCancha()
    {
        return $this->hasOne(PagoCancha::class, 'id_clase', 'id_clase');
    }
}
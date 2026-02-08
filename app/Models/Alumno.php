<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';
    protected $primaryKey = 'id_alumno';
    public $timestamps = true;

    protected $fillable = [
        'id_profesor',
        'nombre',
        'email',
        'telefono',
        'estado',
    ];

    protected $casts = [
        'estado' => 'string',
    ];

    // Relación con profesor
    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor', 'id_profesor');
    }

    // Relación con clases
    public function clases()
    {
        return $this->hasMany(Clase::class, 'id_alumno', 'id_alumno');
    }

    // Relación con pagos de alumnos
    public function pagosAlumnos()
    {
        return $this->hasManyThrough(PagoAlumno::class, Clase::class, 'id_alumno', 'id_clase', 'id_alumno', 'id_clase');
    }
}
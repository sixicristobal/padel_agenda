<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;

    protected $table = 'profesores';
    protected $primaryKey = 'id_profesor';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'email',
        'nombre_complejo',
        'id_cancha_default',
    ];

    // Relación con alumnos
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'id_profesor', 'id_profesor');
    }

    // Relación con canchas (pistas)
    public function canchas()
    {
        return $this->hasMany(Cancha::class, 'id_profesor', 'id_profesor');
    }

    // Relación con clases
    public function clases()
    {
        return $this->hasMany(Clase::class, 'id_profesor', 'id_profesor');
    }

    // Relación con cancha por defecto
    public function canchaDefault()
    {
        return $this->belongsTo(Cancha::class, 'id_cancha_default', 'id_cancha');
    }
}

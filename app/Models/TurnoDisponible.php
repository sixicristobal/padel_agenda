<?php
// Modelo para gestionar los turnos disponibles de cada profesor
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
        'dia_semana', // 0=Domingo, 1=Lunes, ...
        'hora_inicio',
        'hora_fin',
    ];
}

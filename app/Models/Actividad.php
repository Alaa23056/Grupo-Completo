<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividades';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'titulo',
        'descripcion',
        'fecha',
        'hora',
        'precio',
        'lugar',
        'plazas_totales'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function participantes()
    {
        return $this->belongsToMany(
            User::class,
            'inscripciones',
            'actividad_id',
            'usuario_id'
        )->withPivot('fecha_inscripcion');
    }

    public function plazasDisponibles()
    {
        return $this->plazas_totales - $this->participantes()->count();
    }
}
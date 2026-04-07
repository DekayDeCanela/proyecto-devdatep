<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilDetalle extends Model
{
    protected $fillable = [
        'postulante_id', 
        'dni',
        'direccion',
        'estado_civil',
        'fecha_nacimiento'
    ];

    public function postulante()
    {
        return $this->belongsTo(Postulante::class);
    }
}
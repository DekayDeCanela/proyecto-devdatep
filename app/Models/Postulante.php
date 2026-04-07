<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulante extends Model 
{
    protected $table = 'postulantes'; 
    protected $fillable = ['nombre', 'email', 'puesto', 'estado'];

    public function detalle() {
        return $this->hasOne(PerfilDetalle::class, 'postulante_id');
    }
}
<?php
// app/Models/Respuesta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'pregunta',
        'respuesta',
        'categoria'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
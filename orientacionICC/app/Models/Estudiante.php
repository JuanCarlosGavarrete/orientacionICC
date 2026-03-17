<?php
// app/Models/Estudiante.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'numero_identidad',
        'colegio'
    ];

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docentes extends Model
{
   
    protected $fillable = ['nombre_Docente', 'Area_experiencia','Nivel_academico', 'correo'];
}

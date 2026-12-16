<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FamiliaProfesional;

class CicloFormativo extends Model
{
    protected $table = 'ciclos_formativos';

    protected $fillable = [
        'familia_profesional_id',
        'codigo',
        'nombre',
        'grado',
        'descripcion',
    ];

}

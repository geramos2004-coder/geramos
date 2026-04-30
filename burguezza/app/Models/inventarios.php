<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class inventarios extends Model
{
    use HasFactory;

    protected $fillable = [
        'Cantidad',
        'Fecha_Registro',
        'ID_Ingrediente',
    ];

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class detalle_ingreds extends Model
{
    use HasFactory;

    protected $fillable = [
        'ID_Ingrediente',
        'ID_Platillo',
        'Cantidad_Ingre',
    ];
}

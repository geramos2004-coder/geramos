<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstadOrden extends Model
{
    use HasFactory;

    protected $fillable = [
        'Nombre_Estado',
    ];
}

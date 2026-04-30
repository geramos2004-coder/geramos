<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ingrediente extends Model
{
    use HasFactory;

    protected $table = 'ingredientes';
    protected $primaryKey = 'ID_Ingrediente';
    public $timestamps = true;

    protected $fillable = [
        'Nombre_Ingred',
        'Cantidad_Dispo',
        'Fecha_Ingreso',
        
    ];
}

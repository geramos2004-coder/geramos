<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'Fecha_Emision',
        'Total_Pago',
        'Num_Factura',
        'ID_Orden',
        'ID_Cliente',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetalleOrden extends Model
{
    use HasFactory;
     protected $primaryKey = 'ID_Detalle';

    protected $fillable = [
        'Cantidad',
        'Precio',
        'ID_Orden',
        'ID_Platillo',
    ];

     public function platillo()
    {
        return $this->belongsTo(Platillo::class, 'ID_Platillo');
    }
}

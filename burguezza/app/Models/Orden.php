<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Orden extends Model
{
    use HasFactory;

    protected $primaryKey = 'ID_Orden';

    protected $fillable = [
        'ID_Cliente',
        'Fecha',
        'Total',
        'ID_Estado',
    ];

    public function cliente()
{
    return $this->belongsTo(Cliente::class, 'ID_Cliente');
}

     public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'ID_Orden');
    }

    public function estado()
{
    return $this->belongsTo(EstadOrden::class, 'ID_Estado', 'ID_Estado');
}
}

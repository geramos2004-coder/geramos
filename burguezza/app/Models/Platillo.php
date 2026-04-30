<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Platillo extends Model
{
    use HasFactory;

    protected $table = 'platillos';
    protected $primaryKey = 'ID_Platillo';
    public $timestamps = true;

    protected $fillable = [
        'Nomb_Plati',
        'Descrip_Plati',
        'Precio_Plati',
        'id_categoria',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }
}

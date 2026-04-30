<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes'; 

    protected $primaryKey = 'ID_Cliente'; 

    public $timestamps = false;

    protected $fillable = [
        'Nombre_Clie',
        
    ];
}

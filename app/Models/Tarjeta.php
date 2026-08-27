<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarjeta extends Model
{
    use HasFactory;

        protected $fillable = [
        'id_tarjeta',
        'hora_entrada',
        'hora_salida',
        'id_paciente',
    ];
}

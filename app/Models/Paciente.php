<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

        protected $primaryKey = 'id_paciente';

        protected $fillable = [
        'nss',
        'apellido_pat',
        'apellido_mat',
        'nombre',
        'fecha',
    ];
}

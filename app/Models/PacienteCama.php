<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteCama extends Model
{
    use HasFactory;

        protected $fillable = [
        'id_paciente',
        'id_cama',
        'fecha',
    ];
}


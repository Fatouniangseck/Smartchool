<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
    protected $fillable = [
        'Prenom',
        'nom',
        'student_code',
        'id_classe',
        'numero de parent',
        'biometric_template'
    ];
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYearRegistration extends Model
{
    //
    protected $fillable = [
    'academic_year',
    'isWave',
    'wave',
    'registration_from',
    'registration_until',
    ];
}

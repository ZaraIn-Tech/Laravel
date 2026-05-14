<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personatge extends Model
{
    protected $fillable = [
        'nom',
        'especie',
        'any_aparicio'
    ];
}

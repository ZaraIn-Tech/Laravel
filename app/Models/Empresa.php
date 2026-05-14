<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Videojoc;

class Empresa extends Model
{
    protected $table = 'empreses';
    protected $fillable = ['nom','nacionalitat'];
    public function videojocs() {
        return $this->hasMany(Videojoc::class);
    }
}

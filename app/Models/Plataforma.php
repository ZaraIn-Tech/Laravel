<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Videojoc;

class Plataforma extends Model
{
    protected $table = 'plataformes';

    protected $fillable = ['nom'];

    public function videojocs() {
        return $this->belongsToMany(Videojoc::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Empresa;
use App\Models\Plataforma;

class Videojoc extends Model
{
    protected $fillable = ['titol', 'genere', 'any', 'empresa_id'];
    public function empresa() {
        return $this->belongsTo(Empresa::class);
    }
    public function plataformes() {
        return $this->belongsToMany(Plataforma::class);
    }

}



<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $fillable = ['consulta_id', 'medicamentos', 'instrucciones', 'fecha'];

    public function consulta() {
        return $this->belongsTo(Consulta::class);
    }
}

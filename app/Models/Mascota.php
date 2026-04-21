<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
      protected $fillable = ['user_id', 'nombre', 'especie', 'raza', 'edad', 'sexo', 'foto'];

    public function dueno() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function consultas() {
        return $this->hasMany(Consulta::class);
    }
}

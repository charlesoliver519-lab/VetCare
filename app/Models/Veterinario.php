<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veterinario extends Model
{
    protected $fillable = ['user_id', 'especialidad', 'telefono', 'descripcion'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function consultas() {
        return $this->hasMany(Consulta::class);
    }
}

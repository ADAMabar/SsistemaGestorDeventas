<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
        protected $fillable = ['nombre'];

    // Una categoría tiene muchas tareas
    public function tareas()
    {
        return $this->hasMany(Tarea::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
   public function tareas()
{
    return $this->belongsToMany(Tarea::class);
}
}

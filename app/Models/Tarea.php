<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    //protected $fillable = ['titulo', 'completada'];
    // aqui añado la relacion inversa
        protected $fillable = ['titulo', 'completada', 'categoria_id'];

    // Una tarea pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function etiquetas()
{
    return $this->belongsToMany(Etiqueta::class);
}
}


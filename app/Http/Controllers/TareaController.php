<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    // Mostrar todas las tareas
    public function index()
    {
        $tareas = Tarea::all();
        return view('tareas.index', ['tareas' => $tareas]);
    }

    // Mostrar formulario de crear
    public function crear()
    {
        return view('tareas.crear');
    }

    // Guardar tarea nueva en la BD
    public function guardar(Request $request)
    {
         $request->validate([
        'titulo' => 'required|min:3|max:255'
    ]);

    Tarea::create([
        'titulo' => $request->titulo
    ]);

    return redirect('/tareas');
    }

    // Mostrar formulario de editar
    public function editar($id)
    {
        $tarea = Tarea::find($id);
        return view('tareas.editar', ['tarea' => $tarea]);
    }

    // Guardar cambios de la edición
    public function actualizar(Request $request, $id)
    {
        $tarea = Tarea::find($id);
        $tarea->update([
            'titulo' => $request->titulo
        ]);
        return redirect('/tareas');
    }

    // Eliminar tarea
    public function eliminar($id)
    {
        $tarea = Tarea::find($id);
        $tarea->delete();
        return redirect('/tareas');

        
    }

} 
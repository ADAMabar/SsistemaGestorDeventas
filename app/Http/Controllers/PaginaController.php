<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function hola()
    {
        $nombre = 'Carlos';
        return view('hola', ['nombre' => $nombre]);
    }
}


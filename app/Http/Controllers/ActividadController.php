<?php

namespace App\Http\Controllers;

use App\Models\Actividad;

class ActividadController extends Controller
{
    public function index()
    {
        $actividades = Actividad::all();

        return view('inicio', compact('actividades'));
    }
}
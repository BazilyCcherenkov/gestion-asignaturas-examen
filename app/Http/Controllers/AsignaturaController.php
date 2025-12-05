<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Asignatura;

public function crear()
{
    Asignatura::create(['nombre' => 'Química', 'nivel' => 'Secundaria']);
    return "Asignatura creada.";
}

public function listar()
{
    return Asignatura::all(); // retorna JSON
}



class AsignaturaController extends Controller
{
    //
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use Illuminate\Http\Request;
 
class ComentarioController extends Controller
{
    public function index()
    {
        $comentarios = Comentario::all();
        return response()->json($comentarios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mensaje' => 'required|string|max:255',
        ]);

        $comentario = Comentario::create([
            'user_id' => $request->user()->id,
            'mensaje' => $request->mensaje,
        ]);

        $comentario->load('user');

        return response()->json(['comentario' => $comentario]);
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Publicacion;
use App\Models\Comentario;

class CommentController extends Controller
{
    public function process(Request $request){
        $request->validate([
            'post_id' => 'required|exists:publicaciones,id',
            'comentario' => 'required|string|max:500',
        ]);
        $comentario = new Comentario();
        $textoLimpio = strip_tags($request->comentario);


        $comentario->contenido = $textoLimpio;
        $comentario->user_id = auth()->id();
        $comentario->publicacion_id = $request->post_id;

        $comentario->save();

        return redirect()->back()->with('success', 'Comentario publicado'); 

        //'user_id',
        //'publicacion_id',
        //'contenido',
    }
}

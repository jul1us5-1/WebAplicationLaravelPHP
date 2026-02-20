<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Publicacion;
use Illuminate\Http\Request;

class PostsController extends Controller{
    public function process(Request $request){
        $request->validate([
            'contenido' => 'required',
            'imagen' => 'nullable|mimes:jpg,jpeg,png,mp4,mov,avi|max:20480',
        ]);
        $publicacion = new Publicacion();

        $publicacion->contenido = $request->contenido;
        $publicacion->user_id = auth()->id();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            
            // Detectar tipo de archivo (Opcional, pero recomendado si tienes la columna tipo_archivo)
            $extension = $file->getClientOriginalExtension();
            $videoExtensions = ['mp4', 'mov', 'avi'];
            $publicacion->tipo_archivo = in_array($extension, $videoExtensions) ? 'video' : 'image';
            
            // Guardamos el archivo
            $path = $file->store('publicaciones', 'public');
            
            // AQUÍ ESTABA EL ERROR: Usamos 'archivo' en lugar de 'imagen'
            $publicacion->archivo = $path;
        }
        $publicacion->save();
        return redirect()->back();

    }
    public function show()
    {
        $publicaciones = Publicacion::with(['user','comentarios.user','likes'])->latest()->get();
        return view('dashboard',compact('publicaciones'));
    }
    public function destroy($id)
    {
        $post = Publicacion::findOrFail($id);

        if(auth()->id() !== $post->user_id){
            return redirect()->back()->with('error', 'No tienes permiso');
        }
        $post->delete();
        return redirect()->back()->with('success', 'Post eliminado');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Publicacion;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function addOrRemove($id)
    {
        $user = auth()->user();
        $post = Publicacion::findOrFail($id);

        $like = Like::where('user_id',$user->id)
                    ->where('publicacion_id',$post->id)
                    ->first();
        if($like){
            $like->delete();
        }else{
            Like::create([
                'user_id' => $user->id,
                'publicacion_id' => $post->id
            ]);
        }
        return redirect()->back();
    }
}

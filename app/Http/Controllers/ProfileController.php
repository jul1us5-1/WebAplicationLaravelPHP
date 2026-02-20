<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacion;
class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if($user->esInvitado()){
            return redirect()->route('register.form')
                ->withErrors(['msg' => 'Necesitas una cuenta real para ver tu perfil.']);
        }

        $publicaciones = Publicacion::where('user_id',$user->id)->latest()->get();
        return view('profile', compact('user','publicaciones'));
    }
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }
    public function update(Request $request)
    {
        $request->validate([
            'password' => 'required|min:4|same:password_confirm',
        ]);
    }
}

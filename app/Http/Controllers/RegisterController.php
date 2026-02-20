<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // <-- Faltaba importar Auth
use Illuminate\Support\Facades\Mail; // <-- Faltaba importar Mail
use Illuminate\Support\Str;
use App\Mail\ActivateAccountMail;    // <-- Importamos tu clase de Email

class RegisterController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'fullname' => 'required|string|max:255',
            'user' => 'required|string|max:100|unique:users,username',
            'mail' => 'required|email|unique:users,email',
            'password' => 'required|min:4|same:password_confirm',
        ]);

        $token_generado = Str::random(64);

        User::create([
            'fullname' => $request->fullname,
            'username' => $request->user,
            'email' => $request->mail,
            'password' => Hash::make($request->password),
            'is_active' => false,
            'es_admin' => false,
            'token' => $token_generado
        ]);

        // ENVIAR EL CORREO (Esto te faltaba en tu código)
        Mail::to($request->mail)->send(new ActivateAccountMail($token_generado));

        return redirect()->route('activation.notice')->with('acceso_permitido', true);
    }

    public function activate($token){
        $user = User::where('token',$token)->first();
        
        if(!$user){
            return redirect()->route('login')->withErrors(['msg' => 'El enlace de activacion es invalido o ya expiro']);
        }

        // CORRECCIÓN: Antes decías 'updatae' (ERROR), debe ser 'update'
        $user->update([
            'is_active' => true,
            'token' => null,
            'email_verified_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
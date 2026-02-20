<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'user-mail' =>  ['required','email'],
            'password' => ['required'],
        ]);
        if(Auth::attempt(['email' => $request->input('user-mail'),'password' => $request->input('password')])){
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }
        return back()->withErrors([
            'user-mail' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('user-mail');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');// Lo devuelve al login
    }
    public function loginAsGuest()
    {
        Auth::loginUsingId(9999);
        return redirect()->route('dashboard');
    }
}

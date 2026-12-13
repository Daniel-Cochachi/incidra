<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AutenticacionController extends Controller
{
    public function mostrarLogin() : View 
    {
        return view('autenticacion.login');
    }

    public function iniciarSesion(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required','email','max:255'],
            'password' => ['required','string'],
        ]);

        $clave = 'login' . strtolower($credenciales['email'])
            . '|' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($clave, 5)){
            return back()->withErrors([
                'email' => 'Demasiados intentos, intentalo más tarde',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credenciales)){
            RateLimiter::clear($clave);
            $request->session()->regenerate();
            
            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($clave, 60);

        return back()->withErrors([
            'email' => 'Las credenciales son incorrectas',
        ])->onlyInput('email');
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

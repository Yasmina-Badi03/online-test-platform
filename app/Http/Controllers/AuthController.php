<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // Charge ton formulaire personnalisé
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirection selon rôle
            if (Auth::user()->hasRole('admin')) {
                return redirect('/admin');
            } elseif (Auth::user()->hasRole('enseignant')) {
                return redirect('/enseignant');
            } elseif (Auth::user()->hasRole('etudiant')) {
                return redirect('/etudiant');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
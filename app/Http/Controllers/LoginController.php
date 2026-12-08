<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    ///<summary>
    // Affiche le formulaire de connexion.
    ///</summary>
    public function create()
    {
        return view('Login');
    }

    ///<summary>
    // Vérifie les identifiants et ouvre une session.
    ///</summary>
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/my-listings');
        }

        return back()->withErrors(['email' => 'Courriel ou mot de passe invalide.'])->onlyInput('email');
    }

    ///<summary>
    // Déconnecte la personne et invalide sa session.
    ///</summary>
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

}

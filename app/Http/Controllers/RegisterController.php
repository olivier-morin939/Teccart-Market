<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    ///<summary>
    // Affiche le formulaire d’inscription.
    ///</summary>
    public function create()
    {
        return view('Register');
    }

    ///<summary>
    // Valide le formulaire et crée le compte.
    ///</summary>
    public function store(Request $request)
    {
        $data = $request->validate([
            'fname' => ['required', 'string', 'max:70'],
            'lname' => ['required', 'string', 'max:70'],
            'email' => ['required', 'email', 'max:200', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'fname' => $data['fname'],
            'lname' => $data['lname'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/my-listings');
    }
}

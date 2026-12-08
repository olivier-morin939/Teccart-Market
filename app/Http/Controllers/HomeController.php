<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    ///<summary>
    // Affiche la page Accueil.
    ///</summary>
    public function index()
    {
        
        return view('Home', [
            "title" => "Home"

        ]);
    }
}

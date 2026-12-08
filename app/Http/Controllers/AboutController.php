<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    ///<summary>
    // Affiche la page À propos.
    ///</summary>
    public function index()
    {
        
        return view('About', [
            "title" => "About"

        ]);
    }
}

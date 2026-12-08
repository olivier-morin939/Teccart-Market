<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    ///<summary>
    // Affiche la page de contact.
    ///</summary>
    public function index()
    {
        
        return view('Contact', [
            "title" => "Contact"

        ]);
    }
}

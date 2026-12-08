<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'condition',
    ];

    // Permet de récupérer toutes les états.
    public function GetAllStates()
    {
        return $this->all();
    }

}

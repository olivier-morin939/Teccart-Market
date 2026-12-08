<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];
    
    // Permet la récupération de toute les catégories.
    public function GetAllCategories()
    {
        return $this->all();
    }

}

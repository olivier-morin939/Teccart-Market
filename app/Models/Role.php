<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{

    public $timestamps = false;

    // Permet de récupérer un rôle selon son id.
    public function GetRoleById($roleId)
    {
        return $this->find($roleId);
    }
}

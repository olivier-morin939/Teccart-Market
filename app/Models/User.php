<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'fname',
        'lname',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Vérifie si le rôle de cet utilisateur est administrateur.
    public function isAdmin(): bool
    {
        return Role::find($this->role_id)?->name === 'admin';
    }

    // Permet de récupérer un certaine utilisateur.
    public function GetUserById($id)
    {
        return $this->findOrFail($id);
    }
}

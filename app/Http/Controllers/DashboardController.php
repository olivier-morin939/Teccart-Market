<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{

    protected $userObj;
    protected $roleObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->userObj = new User();
        $this->roleObj = new Role();
    }

    ///<summary>
    // Affiche le profil et le rôle de la personne connectée.
    ///</summary>
    public function index()
    {
        $userId = auth()->user()->id;
        $authUser = $this->userObj->find($userId);
        $userRoleId = $authUser->role_id;
        $userRole = $this->roleObj->GetRoleById($userRoleId);

        return view('Dashboard', ['title' => 'Dashboard', 'user' => $authUser, 'userRole' => $userRole]);
    }


    ///<summary>
    // Valide et enregistre les informations du profil.
    ///</summary>
    public function updateFields(Request $request)
    {
        $user = $request->user();
        $validatedData = $request->validate([
            'fname' => ['required', 'string', 'max:70'],
            'lname' => ['required', 'string', 'max:70'],
            'email' => [
                'required',
                'email',
                'max:200',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],
        ]);

        $user->fill($validatedData)->save();

        return redirect('/dashboard')->with('success', 'Vos informations ont été mises à jour.');
    }


    ///<summary>
    // Vérifie le mot de passe actuel et enregistre le nouveau.
    ///</summary>
    public function updatePassword(Request $request)
    {
        $user = $request->user();
        $validatedData = $request->validate([
            'old_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($validatedData['old_password'], $user->password)) {
            return back()->withErrors([
                'old_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($validatedData['password']),
        ])->save();

        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Votre mot de passe a été mis à jour.');
    }


    ///<summary>
    // Supprime le compte et termine la session.
    ///</summary>
    public function delete(Request $request)
    {
        $user = $request->user();
        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Votre compte a été supprimé.');
    }



}

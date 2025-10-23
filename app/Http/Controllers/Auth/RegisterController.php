<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:users,matricule',
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|confirmed',
        ]);

        // Ici on crée un CHEF par défaut
        $user = User::create([
            'matricule' => $request->matricule,
            'nom' => $request->name,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'chef',
            'solde_conges' => 30,   
        ]);

        return redirect()->route('login')->with('success', 'Compte chef créé avec succès. Connectez-vous maintenant.');
    }
}

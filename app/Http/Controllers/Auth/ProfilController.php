<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProfilController extends Controller
{
    public function updatee(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $user->update($request->only(['nom', 'prenom', 'email']));
    return back()->with('success', 'Profil mis à jour !');
}



public function changePassword(Request $request)
{
    $request->validate([
        'old_pass' => 'required',
        'new_pass' => 'required',
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();
    if (!Hash::check($request->old_pass, $user->password)) {
        // Redirige avec erreur sur l'accueil
        return redirect()->route('chef.dashboard')->with('error', 'Ancien mot de passe incorrect.');
    }
    $user->password = Hash::make($request->new_pass);
    $user->save();

    // Redirige avec succès sur l'accueil
    return redirect()->route('chef.dashboard')->with('success', 'Mot de passe changé avec succès.');
}
}

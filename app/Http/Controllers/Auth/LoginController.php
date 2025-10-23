<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Visite;


class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'matricule' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            Visite::create([
            'matricule' => Auth::user()->matricule,
        ]);
            // Rediriger selon le rôle
            if (Auth::user()->role === 'chef') {
               return redirect()->route('chef.dashboard');
            } else {
                return redirect()->route('employe.dashboard');
            }
        }

        return back()->withErrors([
            'matricule' => 'Matricule ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

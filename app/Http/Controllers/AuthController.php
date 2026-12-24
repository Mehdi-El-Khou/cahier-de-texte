<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Gère la connexion.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Tentative de connexion
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Redirection selon le rôle de l'utilisateur
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.index');
                case 'prof':
                    return redirect()->route('prof.index');
                default:
                    Auth::logout();
                    return back()->withErrors(['email' => 'Accès non autorisé pour ce rôle.']);
            }
        }

        // Échec de la connexion
        return back()->withErrors(['email' => 'Les informations de connexion sont incorrectes.']);
    }

    /**
     * Affiche le formulaire d'inscription.
     */
    public function showSignupForm()
    {
        return view('auth.signup');
    }

    /**
     * Gère l'inscription.
     */
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // Création de l'utilisateur
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'prof', // Rôle par défaut
        ]);

        // Redirection vers la page de connexion après inscription
        return redirect()->route('login')->with('success', 'Inscription réussie ! Veuillez vous connecter.');
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Vous vous êtes déconnecté avec succès.');
    }
}

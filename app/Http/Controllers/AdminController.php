<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Affiche la liste des professeurs et leurs emplois du temps.
     */
    public function index()
    {
        // Vérifie si l'utilisateur est admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/login')->withErrors([
                'error' => 'Accès réservé aux administrateurs.',
            ]);
        }

        // Récupère les utilisateurs avec le rôle 'prof'
        $profs = User::where('role', 'prof')->get();

        // Récupère les emplois du temps avec les relations utilisateur et classe
        $schedules = Schedule::with(['user', 'classe'])->get();

        return view('admin.index', compact('profs', 'schedules'));
    }

    /**
     * Ajoute un nouveau professeur.
     */
    public function store(Request $request)
    {
        // Vérifie si l'utilisateur est admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/login')->withErrors([
                'error' => 'Accès réservé aux administrateurs.',
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'prof',
        ]);

        return redirect()->route('admin.index')->with('success', 'Professeur ajouté avec succès');
    }

    /**
     * Supprime un professeur.
     */
    public function destroy($id)
    {
        // Vérifie si l'utilisateur est admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/login')->withErrors([
                'error' => 'Accès réservé aux administrateurs.',
            ]);
        }

        $prof = User::findOrFail($id);
        $prof->delete();

        return redirect()->route('admin.index')->with('success', 'Professeur supprimé avec succès');
    }

    /**
     * Met à jour un professeur.
     */
    public function update(Request $request, $id)
    {
        // Vérifie si l'utilisateur est admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/login')->withErrors([
                'error' => 'Accès réservé aux administrateurs.',
            ]);
        }

        $prof = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $prof->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.index')->with('success', 'Professeur mis à jour avec succès');
    }

    public function updateSchedule(Request $request, $id)
    {
        $request->validate([
            'day' => 'required|string',
            'time' => 'required|date_format:H:i',
            'subject' => 'required|string|max:255',
        ]);
    
        $schedule = Schedule::findOrFail($id);
        $schedule->update([
            'day' => $request->input('day'),
            'time' => $request->input('time'),
            'subject' => $request->input('subject'),
        ]);
    
        return redirect()->route('admin.index')->with('success', 'Emploi du temps mis à jour avec succès.');
    }

    
    

}

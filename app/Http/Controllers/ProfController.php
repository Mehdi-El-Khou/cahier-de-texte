<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Classe;
use App\Models\Report;
use App\Models\CahierTexte;

class ProfController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $schedules = Schedule::where('user_id', $user->id)->get();
        $classes = $user->classes;
        $reports = Report::where('user_id', $user->id)->get();
        $cahierTextes = CahierTexte::where('user_id', $user->id)->get();

        return view('prof.index', compact('user', 'schedules', 'classes', 'reports', 'cahierTextes'));
    }

    // Fonction pour afficher le formulaire de mise à jour
    public function editReport($reportId)
    {
        $report = Report::findOrFail($reportId);
        return view('prof.edit', compact('report'));
    }

    // Fonction pour mettre à jour le rapport et le cahier de texte
    public function updateReport(Request $request, $reportId)
{
    $request->validate([
        'content' => 'required|string',
        'cahier_de_text' => 'required|string',
        
    ]);

    $report = Report::findOrFail($reportId);

    // Mise à jour du rapport
    $report->update([
        'content' => $request->input('content'),
        'updated_at' => $request->input('updated_at'), // Met à jour la date de mise à jour
        'cahier_de_text' => $request->input('cahier_de_text'),
    ]);

    return redirect()->route('prof.index')->with('success', 'Le rapport et le cahier de texte ont été mis à jour avec succès.');
}

}

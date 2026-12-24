<?php

namespace App\Http\Controllers;

use App\Models\CahierDeTexte;
use Illuminate\Http\Request;

class CahierDeTexteController extends Controller
{
    // Afficher le formulaire d'édition du cahier de texte
    public function edit($id)
    {
        $cahierDeTexte = CahierDeTexte::findOrFail($id); // Trouver le cahier de texte par ID

        return view('cahier.edit', compact('cahierDeTexte')); // Retourner la vue avec les données
    }

    // Mettre à jour le cahier de texte
    public function update(Request $request, $id)
    {
        // Valider les données
        $request->validate([
            'content' => 'required|string', // Assurez-vous que le contenu est une chaîne de caractères
        ]);

        // Trouver le cahier de texte
        $cahierDeTexte = CahierDeTexte::findOrFail($id);

        // Mettre à jour le contenu
        $cahierDeTexte->content = $request->input('content');
        $cahierDeTexte->save(); // Sauvegarder les modifications

        return redirect()->route('cahier.edit', ['id' => $id])->with('success', 'Cahier de texte mis à jour avec succès.');
    }
}


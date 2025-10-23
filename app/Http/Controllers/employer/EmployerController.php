<?php

namespace App\Http\Controllers\employer;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TypeConge;
use App\Models\DemandeConge;
use App\Models\SortieConge;
use App\Models\Visite;

class EmployerController extends Controller
{

    public function showDemandeForm()
    {
        $types = TypeConge::all();
        $user = Auth::user();
        $solde = $user->solde_conges;

        // Récupérer toutes les demandes de l’utilisateur connecté
        $demandes = DemandeConge::where('user_matricule', $user->matricule)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('employer.DemandE', compact('types', 'solde', 'demandes'));
}
    public function store(Request $request)
    {
        $request->validate([
            'type_conge_id' => 'required|exists:types_conges,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'commentaire' => 'nullable|string'
        ]);

        $user = Auth::user();

        // Calcul du nombre de jours demandés
        $joursDemandes = (new \Carbon\Carbon($request->date_debut))
            ->diffInDays(new \Carbon\Carbon($request->date_fin)) ;

        // Vérifier si le solde est suffisant
        if ($joursDemandes > $user->solde_conges) {
            return redirect()->back()->with('error', "Votre solde de congés est insuffisant (solde actuel : {$user->solde_conges} jours).");
        }

        // Création de la demande
        DemandeConge::create([
            'user_matricule' => $user->matricule,
            'type_conge_id' => $request->type_conge_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'commentaire' => $request->commentaire,
            'statut' => 'En cours',
        ]);

        return redirect()->back()->with('success', 'Demande envoyée !');
    }

    public function historique(Request $request)
    {
        $user = Auth::user();

        // Année sélectionnée (par défaut année en cours)
        $annee = $request->input('annee', date('Y'));

        // Récupérer seulement les demandes de cet employé dans l'année choisie
        $demandes = DemandeConge::where('user_matricule', $user->matricule)
            ->whereRaw('EXTRACT(YEAR FROM created_at) = ?', [$annee])
            ->with('typeConge')
            ->orderBy('date_debut', 'desc')
            ->get();

        // Récupérer la liste des années disponibles pour cet employé
        $annees = DemandeConge::where('user_matricule', $user->matricule)
            ->selectRaw('EXTRACT(YEAR FROM created_at) as annee')
            ->distinct()
            ->orderBy('annee', 'desc')
            ->pluck('annee');

        return view('employer.historique', compact('demandes', 'annees', 'annee'));
    }


}

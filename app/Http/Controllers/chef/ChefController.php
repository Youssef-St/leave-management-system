<?php

namespace App\Http\Controllers\chef;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TypeConge;
use App\Models\DemandeConge;
use App\Models\SortieConge;
use App\Models\Visite;
use Illuminate\Support\Facades\DB;


class ChefController extends Controller
{
public function accueil()
{
    $user = Auth::user();

    // Tous les employés créés par ce chef (on récupère leur matricule)
    $usersChef = User::where('created_by', $user->matricule)->pluck('matricule');  

    // --- Employés en congé / non en congé ---
    $usersEnConge = SortieConge::whereIn('matricule', $usersChef)
        ->distinct('matricule')
        ->count('matricule');

    $usersTotal = $usersChef->count();
    $usersNonConge = $usersTotal - $usersEnConge;

    // --- Visites par jour (seulement pour ses employés) ---
    $visitesParJour = Visite::whereIn('matricule', $usersChef) // ⚠️ adapte si le champ est différent
        ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    // --- Compter les enregistrements (seulement ses employés) ---
    $nbUtilisateurs = $usersTotal;
    $nbTypes        = TypeConge::count(); // global (à garder ou filtrer selon besoin)
    $nbDemandes     = DemandeConge::whereIn('user_matricule', $usersChef)->count();
    $nbSorties      = SortieConge::whereIn('matricule', $usersChef)->count();

    return view('chef.accueil', compact(
        'nbUtilisateurs', 'nbTypes', 'nbDemandes', 'nbSorties',
        'usersEnConge', 'usersNonConge', 'visitesParJour','user'
    ));
}


    public function listeEmployes()
{
    // Tu peux filtrer par rôle si tu veux seulement les employés
    $users = User::where('created_by', Auth::user()->matricule)->get();
    return view('chef.liste_employes', compact('users'));
}

public function supprimerEmploye($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('chef.employes')->with('success', 'Employé supprimé avec succès.');
}

public function ajouterEmploye(Request $request)
{
    $validated = $request->validate([
        'matricule' => 'required|unique:users,matricule',
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:users,email',
        'solde_conges' => 'required|integer|min:0',
        'password' => 'required|string',
    ]);

    $user = new User($validated);
    $user->role = 'employe';
    $user->password = bcrypt($request->password); // Mot de passe temporaire
    // Ajouter le matricule du chef qui crée l'utilisateur
    $user->created_by = Auth::user()->matricule;
    $user->save();

    return redirect()->route('chef.employes')->with('success', 'Employé ajouté avec succès, mot de passe temporaire défini.');
}

public function listeDemandes(Request $request)
{
    $chefMatricule = Auth::user()->matricule; // chef connecté

    // Année sélectionnée (par défaut = actuelle)
    $annee = $request->input('annee', date('Y'));

    // Récupérer les demandes de congé liées aux employés créés par ce chef
    $demandes = DemandeConge::whereRaw('EXTRACT(YEAR FROM created_at) = ?', [$annee])
        ->whereHas('user', function ($query) use ($chefMatricule) {
            $query->where('created_by', $chefMatricule);
        })
        ->with('typeConge', 'user')
        ->orderBy('date_debut', 'desc')
        ->get();

    // Années disponibles mais seulement pour les demandes de ce chef
    $annees = DemandeConge::whereHas('user', function ($query) use ($chefMatricule) {
            $query->where('created_by', $chefMatricule);
        })
        ->selectRaw('EXTRACT(YEAR FROM created_at) as annee')
        ->distinct()
        ->orderBy('annee', 'desc')
        ->pluck('annee');

    return view('chef.demande', compact('demandes', 'annees', 'annee'));
}



public function updateStatut(Request $request, $id)
{
    $request->validate([
        'statut' => 'required|in:Validé,Rejeté',
        'commentaire_chef' => 'nullable|string'
    ]);

    $demande = DemandeConge::findOrFail($id);

    // Mettre à jour le statut et le commentaire
    $demande->statut = $request->statut;
    $demande->reponse_commentaire = $request->commentaire_chef;
    $demande->save();

    // Si la demande est validée → soustraire du solde + ajouter sortie_conges
    if ($request->statut === 'Validé') {
        $user = $demande->user;

        if ($user) {
            // Calculer le nombre de jours
            $jours = (new \Carbon\Carbon($demande->date_debut))
                ->diffInDays(new \Carbon\Carbon($demande->date_fin)) + 1;

            // Réduire le solde
            $user->solde_conges = max(0, $user->solde_conges - $jours);
            $user->save();

            // Insérer dans la table sortie_conges
            DB::table('sortie_conges')->insert([
                'matricule'   => $user->matricule,
                'type_conge_id' => $demande->type_conge_id,
                'date_debut' => $demande->date_debut,
                'date_fin'   => $demande->date_fin,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    return redirect()->back()->with('success', 'Décision enregistrée avec succès.');
}

    public function historique(Request $request)
    {
        $chefMatricule = Auth::user()->matricule;

        // Année sélectionnée par défaut : année en cours
        $year = $request->input('year', date('Y'));

        // Générer un tableau d'années pour le dropdown
        $years = range(date('Y'), 2000);

        // Récupérer les utilisateurs créés par ce chef dans l'année sélectionnée
        $users = User::where('created_by', $chefMatricule)
                    ->whereYear('created_at', $year)
                    ->get();

        // Récupérer les demandes de congé de ces utilisateurs pour la même année
        $demandes = DemandeConge::whereIn('user_matricule', $users->pluck('matricule'))
                                ->whereYear('created_at', $year)
                                ->get();

        return view('chef.historique', compact('users', 'demandes', 'year', 'years'));
    }

    public function updateSoldeConges(Request $request)
    {
        $request->validate([
            'solde_conges' => 'required|integer|min:0',
        ]);

        $chefMatricule = Auth::user()->matricule;

        // Mettre à jour tous les utilisateurs créés par ce chef
        User::where('created_by', $chefMatricule)
            ->update(['solde_conges' => $request->solde_conges]);

        return redirect()->back()->with('success', 'Solde de congés mis à jour pour tous les utilisateurs.');
    }


    public function sortieConges()
    {
        $chefMatricule = Auth::user()->matricule;


        // Supprimer les congés expirés avant affichage
        DB::table('sortie_conges')
            ->where('date_fin', '<', now()->toDateString())
            ->delete();

        // Récupérer les sorties de congés des employés créés par ce chef
        $sortieConges = DB::table('sortie_conges')
            ->join('users', 'users.matricule', '=', 'sortie_conges.matricule')
            ->join('types_conges', 'types_conges.id', '=', 'sortie_conges.type_conge_id')
            ->where('users.created_by', $chefMatricule)
            ->select(
                'sortie_conges.*',
                'users.nom',
                'users.email',
                'types_conges.nom as congesN'
            )
            ->orderBy('sortie_conges.date_debut', 'desc')
            ->get();

        return view('chef.sortie', compact('sortieConges'));
    }

    // Afficher la liste
    public function typeConges()
    {
        $types = TypeConge::all();
        return view('chef.type_conges', compact('types'));
    }

    // Ajouter
    public function storeTypeConge(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        TypeConge::create($request->only('nom', 'description'));

        return redirect()->route('chef.type_conges')->with('success', 'Type de congé ajouté');
    }

    // Modifier
    public function updateTypeConge(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $type = TypeConge::findOrFail($id);
        $type->update($request->only('nom', 'description'));

        return redirect()->route('chef.type_conges')->with('success', 'Type de congé modifié');
    }

    // Supprimer
    public function deleteTypeConge($id)
    {
        $type = TypeConge::findOrFail($id);
        $type->delete();

        return redirect()->route('chef.type_conges')->with('success', 'Type de congé supprimé');
    }
    
}

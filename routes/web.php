<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\chef\ChefController;
use App\Http\Controllers\employer\EmployerController;
use App\Http\Controllers\Auth\ProfilController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');





// Dashboards selon rôle


Route::get('/chef/accueil', [ChefController::class, 'accueil'])->name('chef.dashboard');

Route::patch('/profil/update', [ProfilController::class, 'updatee'])->name('profil.update');
Route::post('/change-password', [ProfilController::class, 'changePassword'])->name('user.change-password')->middleware('auth');


Route::get('/employes', [ChefController::class, 'listeEmployes'])
    ->name('chef.employes');
Route::delete('/employes/{id}/supprimer', [ChefController::class, 'supprimerEmploye'])
    ->name('chef.employe.supprimer');
Route::post('/employes/ajouter', [ChefController::class, 'ajouterEmploye'])
    ->name('chef.employe.ajouter');
Route::get('/chef/demandes', [ChefController::class, 'listeDemandes'])->name('chef.demandes');
Route::post('/chef/demandes/{id}/statut', [ChefController::class, 'updateStatut'])->name('chef.demandes.updateStatut');
Route::get('/chef/historique', [ChefController::class, 'historique'])->name('chef.historique')->middleware('auth');
Route::post('/chef/solde-conges', [ChefController::class, 'updateSoldeConges'])->name('chef.updateSoldeConges')->middleware('auth');
Route::get('/chef/sortie-conges', [ChefController::class, 'sortieConges'])
    ->name('chef.sortie-conges');


Route::get('/chef/type-conges', [ChefController::class, 'typeConges'])->name('chef.type_conges');
Route::post('/chef/type-conges', [ChefController::class, 'storeTypeConge'])->name('chef.store_type_conge');
Route::put('/chef/type-conges/{id}', [ChefController::class, 'updateTypeConge'])->name('chef.update_type_conge');
Route::delete('/chef/type-conges/{id}', [ChefController::class, 'deleteTypeConge'])->name('chef.delete_type_conge');



///////////////////////////////////////////////////////////////
Route::get('/employer/accueil', [EmployerController::class, 'showDemandeForm'])->name('employe.dashboard');
Route::post('/employer/demande', [EmployerController::class, 'store'])->name('conges.demande');
Route::get('/employer/historique', [EmployerController::class, 'historique'])
    ->name('employe.historique');


Route::get('/hash-passwords', function () {
    $users = User::all();
    foreach ($users as $user) {
        // Vérifie si le mot de passe n'est pas déjà haché
        if (!str_starts_with($user->password, '$2y$')) {
            $user->password = Hash::make($user->password);
            $user->save();
        }
    }
    return 'Tous les mots de passe ont été hachés !';
});

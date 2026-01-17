<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PaymentController;
use App\Models\Disponibilite;
use App\Http\Controllers\CoursFormationController;
use App\Http\Controllers\AboutController;
  use App\Http\Controllers\DisponibiliteController;
  use App\Http\Controllers\NotificationController;


use App\Http\Controllers\RessourceController;

Route::middleware(['auth'])->group(function () {
    Route::get(
        '/cours/{cours_id}/ressources/create',
        [RessourceController::class, 'create']
    )->name('ressources.create');
       Route::post(
        '/cours/{cours_id}/ressources',
        [RessourceController::class, 'store']
    )->name('ressources.store');

Route::resource('coursFormation', CoursFormationController::class);

Route::get('/ressources/{id}/download', [RessourceController::class, 'download'])->name('ressources.download');

});
/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'))->name('home');
Route::get('/about', [FormateurController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| Accès refusé
|--------------------------------------------------------------------------
*/
Route::get('/acces-refuse', function () {
    return redirect('/login')
        ->with('error', 'Veuillez vous connecter pour accéder aux cours et formations.');
})->name('acces.refuse');

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Apprenant
|--------------------------------------------------------------------------
*/
Route::get('/apprenant/dashboard', function () {
    if (!Auth::check()) return redirect('/login');

    if (strtolower(Auth::user()->role) !== 'apprenant') {
        abort(403, 'Accès interdit');
    }

    return view('apprenant.dashboard');
})->name('apprenant.dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard Formateur
|--------------------------------------------------------------------------
*/


  




/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/






/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/



Route::middleware('auth')->group(function () {

    // 🔹 Dashboard Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

 
// Utilisez simplement
Route::middleware(['auth'])->prefix('formateur')->name('formateur.')->group(function () {
    Route::get('/dashboard', [FormateurController::class, 'dashboard'])->name('dashboard');
    Route::get('/cours/{id}', [FormateurController::class, 'coursDetails'])->name('cours.details');
        
    // 👇 Ajoutez ces routes
    Route::get('/cours/{id}/modifier', [FormateurController::class, 'editCours'])->name('cours.edit');
    Route::put('/cours/{id}', [FormateurController::class, 'updateCours'])->name('cours.update');
});
     Route::post('/formateur/{id}/assign', [AdminController::class, 'assignFormateur'])->name('formateur.assign');
    Route::delete('/formateur/{id}', [AdminController::class, 'deleteFormateur'])->name('formateur.delete');
    
    Route::post('/admin/formateur/{id}/assign', [AdminController::class, 'assignFormateur'])->name('admin.formateur.assign');
    Route::put('/admin/formateur/{id}/update', [AdminController::class, 'updateFormateur'])->name('admin.formateur.update');
    Route::delete('/admin/formateur/{id}/delete', [AdminController::class, 'deleteFormateur'])->name('admin.formateur.delete');

    // 🔹 Gestion Apprenants
    Route::put('/admin/apprenant/{id}/update', [AdminController::class, 'updateApprenant'])->name('admin.apprenant.update');
    Route::delete('/admin/apprenant/{id}/delete', [AdminController::class, 'deleteApprenant'])->name('admin.apprenant.delete');

    // 🔹 Gestion Cours
    Route::post('/admin/cours/store', [AdminController::class, 'storeCours'])->name('admin.cours.store');
    Route::get('/admin/cours/{id}/edit', [AdminController::class, 'editCours'])->name('admin.cours.edit');
    Route::put('/admin/cours/{id}/update', [AdminController::class, 'updateCours'])->name('admin.cours.update');
    Route::delete('/admin/cours/{id}/destroy', [AdminController::class, 'destroyCours'])->name('admin.cours.destroy');

    // 🔹 Gestion Emplois du temps
    Route::post('/admin/emplois/store', [AdminController::class, 'storeEmploi'])->name('admin.emplois.store');
    Route::delete('/admin/emplois/{id}/delete', [AdminController::class, 'destroyEmploi'])->name('admin.emplois.delete');

    // 🔹 Dashboard Formateur
    Route::get('/formateur/dashboard', [FormateurController::class, 'dashboard'])->name('formateur.dashboard');
Route::middleware(['auth'])->prefix('formateur')->name('formateur.')->group(function () {
    Route::get('/dashboard', [FormateurController::class, 'dashboard'])->name('dashboard');
    Route::get('/cours/{id}', [FormateurController::class, 'coursDetails'])->name('cours.details');
    Route::get('/cours/{id}/modifier', [FormateurController::class, 'editCours'])->name('cours.edit');
    Route::put('/cours/{id}', [FormateurController::class, 'updateCours'])->name('cours.update');
    
    // 👇 Nouvelles routes pour les questions
    Route::get('/questions', [FormateurController::class, 'questions'])->name('questions');
    Route::post('/questions/{id}/repondre', [FormateurController::class, 'repondreQuestion'])->name('questions.repondre');
});
    // 🔹 Dashboard Apprenant
    Route::get('/apprenant/dashboard', [ApprenantController::class, 'dashboard'])->name('apprenant.dashboard');
    
Route::middleware(['auth'])->group(function () {
    Route::post(
        '/apprenant/cours/{cours}/question',
        [ApprenantController::class, 'poserQuestion']
    )->name('apprenant.cours.question');
});
 // 👇 Nouvelles routes pour les cours
    Route::get('/cours', [ApprenantController::class, 'mesCours'])->name('cours.index');
    Route::get('/cours/{id}', [ApprenantController::class, 'showCours'])->name('cours.show');
    Route::get('/cours/{id}/telecharger', [ApprenantController::class, 'telechargerSupport'])->name('cours.telecharger');
    Route::post('/cours/{id}/question', [ApprenantController::class, 'poserQuestion'])->name('cours.question');
    
    Route::post('/apprenant/disponibilite', [ApprenantController::class, 'storeDisponibilite'])->name('disponibilite');
    Route::post('/apprenant/update-profile', [ApprenantController::class, 'updateProfile'])->name('update.profile');
   // Notifier le démarrage d'un cours
Route::post('/admin/cours/{cours}/notify-start', [AdminController::class, 'notifyCourseStart'])
    ->name('admin.cours.notify-start')
    ->middleware('auth');

// Notifier la fin d'un cours
Route::post('/admin/cours/{cours}/notify-end', [AdminController::class, 'notifyCourseEnd'])
    ->name('admin.cours.notify-end')
    ->middleware('auth');

    


// Envoi manuel de notifications depuis le dashboard admin
Route::post('/admin/notifications/send', [AdminController::class, 'envoyerNotification'])
     ->name('admin.notifications.send')
     ->middleware(['auth']); // ou auth + admin si tu veux sécuriser

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

});







Route::middleware(['auth'])->group(function () {
    Route::get('/apprenant/dashboard', [ApprenantController::class, 'dashboard'])->name('apprenant.dashboard');
  
Route::middleware(['auth'])->group(function () {
    Route::post('/disponibilites', [DisponibiliteController::class, 'store'])
         ->name('disponibilites.store');
});

    Route::post('/apprenant/messages', [MessageController::class, 'envoyer'])->name('messages.envoyer');

});





/*
|--------------------------------------------------------------------------
| ROUTES FORMATEUR & ADMIN – GESTION DES COURS
|--------------------------------------------------------------------------
*/






Route::middleware(['auth'])->group(function () {

   // Page de paiement
Route::get('formations/{formation}/paiement', [PaymentController::class, 'show'])->name('payment.page');

// Paiement Mobile Money
Route::post('formations/{formation}/paiement/mobile', [PaymentController::class, 'mobile'])->name('payment.mobile');

// Paiement Orange Money
Route::post('formations/{formation}/paiement/orange', [PaymentController::class, 'orange'])->name('payment.orange');

});



   







 
    
// --------------------------
// Dashboard Admin (protégé)
// --------------------------


// --------------------------
// Formateur définit son mot de passe
// --------------------------

// Afficher le formulaire de création du mot de passe
Route::get('/set-password/{token}', [FormateurAuthController::class, 'showSetPasswordForm'])
    ->name('formateur.set-password.form');

// Enregistrer le mot de passe
Route::post('/set-password/{token}', [FormateurAuthController::class, 'setPassword'])
    ->name('formateur.set-password.store');


/*
|--------------------------------------------------------------------------
| Formations
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/formations', [FormationController::class, 'index'])->name('formations.index');
    Route::get('/formations/{formation}', [FormationController::class, 'show'])->name('formations.show');
});



/*
|--------------------------------------------------------------------------
| Cours
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Routes protégées par auth
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard apprenant
    Route::get('/apprenant/dashboard', function () {
        $user = auth()->user();
        $formations = $user->formations()->withPivot('is_paid', 'payment_date')->get();
        return view('apprenant.dashboard', compact('formations'));
    })->name('apprenant.dashboard');

    // Liste des cours accessibles uniquement si l'apprenant a payé
    Route::get('/cours', [CoursController::class, 'index'])->name('cours.index');
    Route::get('/cours/{cours}', [CoursController::class, 'show'])->name('cours.show');
    Route::get('/mes-cours', [CoursController::class, 'mesCours'])
        ->name('cours.mes');

    Route::get('/cours', [CoursController::class, 'index'])
        ->name('cours.index');

    Route::get(
        '/formations/{formation}/cours',
        [CoursController::class, 'showByFormation']
    )->name('cours.showByFormation');

    // Paiement pour les formations
    Route::get('/paiement/{formation}', [PaymentController::class, 'show'])->name('payment.page');
    Route::post('/paiement/{formation}/mobile', [PaymentController::class, 'mobile'])->name('payment.mobile');
    Route::post('/paiement/{formation}/orange', [PaymentController::class, 'orange'])->name('payment.orange');

    // Disponibilités
    Route::post('/disponibilite', function (\Illuminate\Http\Request $request) {
        Disponibilite::create([
            'user_id' => auth()->id(),
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
        ]);
        return back()->with('success', 'Disponibilité envoyée');
    })->name('disponibilite');

    // Messagerie
    Route::prefix('messages')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/create', [MessageController::class, 'create'])->name('messages.create');
        Route::post('/store', [MessageController::class, 'store'])->name('messages.store');
        Route::patch('/mark-as-read/{id}', [MessageController::class, 'markAsRead'])->name('messages.markAsRead');
    });




});
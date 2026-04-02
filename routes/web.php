<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Exports\EtudiantsExport;
use App\Exports\EnseignantsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------   ------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login'); // Assurez-vous que la vue 'login.blade.php' existe dans 'resources/views'
})->name('login');




/*Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
});*/

Route::middleware(['role:enseignant'])->group(function () {
    Route::get('/enseignant', function () {
        return view('enseignant.dashboard');
    });
});

Route::middleware(['role:etudiant'])->group(function () {
    Route::get('/etudiant', function () {
        return view('etudiant.dashboard');
    });
});
Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');




Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Route GET pour afficher le formulaire
Route::get('/admin/ajouter-etudiant', [AdminController::class, 'afficherFormulaireAjout'])
    ->name('admin.ajouterEtudiant.formulaire');
// Route POST pour soumettre le formulaire
Route::post('/admin/ajouter-etudiant', [AdminController::class, 'ajouterEtudiant'])->name('admin.ajouterEtudiant.submit');




Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
}); 
Route::get('/admin/etudiants', [AdminController::class, 'gererEtudiants'])->name('admin.etudiants');
Route::get('/admin/enseignants', [AdminController::class, 'gererEnseignants'])->name('admin.enseignants');
Route::get('/admin/modules', [AdminController::class, 'gererModules'])->name('admin.modules');
Route::get('/admin/parametres', [AdminController::class, 'parametres'])->name('admin.parametres');


Route::get('/admin/etudiants/filtrer', [AdminController::class, 'filtrerEtudiants'])->name('admin.etudiants.filtrer');



Route::get('/admin/etudiants/{id}/edit', [AdminController::class, 'editEtudiant'])->name('admin.etudiants.edit');

Route::put('/admin/etudiants/{id}', [AdminController::class, 'updateEtudiant'])->name('admin.etudiants.update');
Route::delete('/admin/etudiants/{id}', [AdminController::class, 'destroyEtudiant'])->name('admin.etudiants.destroy');



Route::get('/admin/etudiants/export', function () {
    return Excel::download(new EtudiantsExport, 'etudiants.xlsx');
})->name('admin.etudiants.export');





Route::get('/admin/enseignants', [AdminController::class, 'gererEnseignants'])->name('admin.enseignants');
Route::get('/admin/enseignants/ajouter', [AdminController::class, 'afficherFormulaireAjoutEnseignant'])->name('admin.enseignants.ajouter');
Route::post('/admin/enseignants/ajouter', [AdminController::class, 'ajouterEnseignant'])->name('admin.enseignants.ajouter.submit');
Route::get('/admin/enseignants/{id}/edit', [AdminController::class, 'editEnseignant'])->name('admin.enseignants.edit');
Route::put('/admin/enseignants/{id}', [AdminController::class, 'updateEnseignant'])->name('admin.enseignants.update');
Route::delete('/admin/enseignants/{id}', [AdminController::class, 'destroyEnseignant'])->name('admin.enseignants.destroy');

Route::get('/admin/enseignants/filtrer', [AdminController::class, 'filtrerEnseignants'])->name('admin.enseignants.filtrer');



Route::get('/admin/enseignants/export', function () {
    return Excel::download(new EnseignantsExport, 'enseignants.xlsx');
})->name('admin.enseignants.export');




Route::get('/admin/modules/filtrer', [AdminController::class, 'gererModules'])->name('admin.modules.filtrer');
Route::get('/admin/modules/{id}/edit', [AdminController::class, 'editModule'])->name('admin.modules.edit');
Route::delete('/admin/modules/{id}', [AdminController::class, 'destroyModule'])->name('admin.modules.destroy');
Route::get('/admin/modules/create', [AdminController::class, 'createModule'])->name('admin.modules.create');

Route::post('/admin/modules/store', [AdminController::class, 'storeModule'])->name('admin.modules.store');

Route::get('/admin/modules', [AdminController::class, 'gererModules'])->name('admin.modules');


Route::get('/admin/modules/filtrer', [AdminController::class, 'filtrerModules'])->name('admin.modules.filtrer');


Route::put('/admin/modules/{id}', [AdminController::class, 'updateModule'])->name('admin.modules.update');



Route::get('/admin/classes/par-filiere', [AdminController::class, 'getClassesParFiliere'])->name('admin.classes.parFiliere');

Route::get('/admin/groupes/parClasse', [AdminController::class, 'getGroupesParClasse'])->name('admin.groupes.parClasse');



//========================================== les routes de enseignants===================================================





    
    //Dashboard
    Route::middleware(['role:enseignant'])->group(function () {
        Route::get('/enseignant', [EnseignantController::class, 'dashboard'])->name('enseignant.dashboard');
    });    
    // Gérer les questions
    Route::get('/enseignant/questions', [EnseignantController::class, 'questions'])->name('enseignant.questions');


    // Ajouter une question
    Route::get('/enseignant/questions/create', [EnseignantController::class, 'createQuestion'])->name('enseignant.questions.create');
    Route::post('/enseignant/questions/store', [EnseignantController::class, 'storeQuestion'])->name('enseignant.questions.store');
    
    // Afficher une question
    Route::get('/enseignant/questions/{id}', [EnseignantController::class, 'show_question'])->name('enseignant.questions.show');
    
    
    // supprimer une question
    Route::delete('/enseignant/questions/{id}', [EnseignantController::class, 'deleteQuestion'])->name('enseignant.questions.delete');
    

    //------------pour filtrer les classe puis les modules dans le formulaire d'ajout de questions
    Route::get('/enseignant/modules-par-classe', [EnseignantController::class, 'getModulesParClasse'])->name('enseignant.modules.par.classe');    
    
    


    Route::middleware(['role:enseignant'])->group(function () {
        // Gestion des tests
    Route::get('/enseignant/tests', [EnseignantController::class, 'tests'])->name('enseignant.tests');
    Route::get('/enseignant/tests/create', [EnseignantController::class, 'createTest'])->name('enseignant.tests.create');
    Route::post('/enseignant/tests/store', [EnseignantController::class, 'storeTest'])->name('enseignant.tests.store');
    Route::get('/enseignant/tests/{id_test}', [EnseignantController::class, 'showTest'])->name('enseignant.show_test');
    Route::delete('/enseignant/tests/{id_test}', [EnseignantController::class, 'deleteTest'])->name('enseignant.delete_test');
    //------------pour filtrer les classe et  les groupes dans le formulaire d'ajout de Test
    Route::get('/classes-par-module', [EnseignantController::class, 'getClassesByModule'])->name('classes.by.module');
    Route::get('/groupes-par-classe', [EnseignantController::class, 'getGroupesByClasse'])->name('groupes.by.classe');


    //Exporter les résultats
    Route::get('/enseignant/test/{id}/export', [EnseignantController::class, 'exportResultats'])->name('enseignant.export.resultats');
    
    // Modifier test
    Route::get('/enseignant/test/{id}/edit', [EnseignantController::class, 'editTest'])->name('enseignant.test.edit');
    Route::put('/enseignant/test/{id}', [EnseignantController::class, 'updateTest'])->name('enseignant.test.update');    
    
    
    
    
    Route::get('/enseignant/resultats', [EnseignantController::class, 'consulterResultats'])->name('enseignant.resultats');


});     



//========================================== les routes des etudiants===================================================

Route::middleware(['auth', 'role:etudiant'])->group(function () {
    Route::get('/etudiant', function () {
        return redirect()->route('etudiant.dashboard');
    });

    
    Route::get('/etudiant/dashboard', [EtudiantController::class, 'dashboard'])->name('etudiant.dashboard');
    
});

Route::middleware(['role:etudiant'])->group(function () {
    Route::get('/etudiant/tests/{id_test}/result', [EtudiantController::class, 'showResult'])->name('etudiant.test.result');
    Route::get('/etudiant/tests', [EtudiantController::class, 'listTests'])->name('etudiant.tests'); // Liste des tests
    Route::get('/etudiant/tests/{id_test}', [EtudiantController::class, 'show'])->name('etudiant.test.show'); // Afficher un test
    Route::post('/etudiant/tests/{id_test}/submit', [EtudiantController::class, 'submit'])->name('etudiant.test.submit'); // Soumettre un test
});

Route::middleware(['auth', 'role:etudiant'])->group(function () {
    Route::get('/etudiant/tests/{id_test}/{index}', [EtudiantController::class, 'showQuestion'])->name('etudiant.test.showQuestion');
    Route::post('/etudiant/tests/{id_test}/{index}', [EtudiantController::class, 'submitQuestion'])->name('etudiant.test.submitQuestion');
    Route::get('/etudiant/tests/{id_test}/finish', [EtudiantController::class, 'finishTest'])->name('etudiant.test.finish');
    Route::post('/etudiant/tests/{id_test}/{index}/skip', [EtudiantController::class, 'skipQuestion'])->name('etudiant.test.skipQuestion');
});

//update question
Route::prefix('enseignant')->middleware(['auth', 'role:enseignant'])->group(function () {
    Route::get('/questions/{id}/edit', [EnseignantController::class, 'editQuestion'])
        ->name('enseignant.questions.edit');
    Route::put('/questions/{id}', [EnseignantController::class, 'updateQuestion'])
        ->name('enseignant.questions.update');
});
<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;
use App\Models\Groupe;
//pour l'exportation des resultats
use Illuminate\Support\Str;

class EnseignantController extends Controller
{
     


    
public function questions(Request $request)
{
    // Récupérer l'enseignant connecté
    $enseignantId = auth()->user()->id;

    // Récupérer les modules assignés à cet enseignant
    $modules = DB::table('module')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->where('module_enseignant.id_enseignant', $enseignantId)
        ->select('module.id_module', 'module.nom_module')
        ->get();

    // Récupérer les classes associées aux modules de l'enseignant
    $classes = DB::table('module_classe')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->whereIn('module_classe.id_module', $modules->pluck('id_module'))
        ->select('classe.nom_classe')
        ->distinct()
        ->get();      

    // Récupérer les questions associées aux modules de l'enseignant
    $query = DB::table('question')
        ->join('module', 'question.id_module', '=', 'module.id_module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->select(
            'question.id_question',
            'question.ennonce',
            'module.nom_module',
            'module_classe.nom_classe'
        )
        ->whereIn('question.id_module', $modules->pluck('id_module'));

    // Appliquer des filtres si nécessaire (par exemple, module ou classe)
    if ($request->filled('module')) {
        $query->where('module.id_module', $request->module);
    }

    if ($request->filled('classe')) {
        $query->where('module_classe.nom_classe', $request->classe);
    }

    $questions = $query->get();

    // Retourner la vue avec les questions, modules et classes
    return view('enseignant.questions', compact('questions', 'modules', 'classes'));
}
    


    public function createQuestion(Request $request)
    {
        $enseignantId = auth()->user()->id;

        // Récupérer les modules assignés à cet enseignant
        $modulesQuery = DB::table('module')
            ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
            ->where('module_enseignant.id_enseignant', $enseignantId)
            ->select('module.id_module', 'module.nom_module');

        // Si une classe est sélectionnée, filtrer les modules par classe
        if ($request->filled('classe')) {
            $modulesQuery->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
                        ->where('module_classe.nom_classe', $request->classe);
        }

        $modules = $modulesQuery->distinct()->get();

        // Récupérer toutes les classes associées aux modules de l'enseignant
        $classes = DB::table('module_classe')
            ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
            ->whereIn('module_classe.id_module', DB::table('module_enseignant')
                ->where('id_enseignant', $enseignantId)
                ->pluck('id_module'))
            ->select('classe.nom_classe')
            ->distinct()
            ->get();

        // Retourner la vue avec les données
        return view('enseignant.create_question', compact('modules', 'classes'));
    }

    
public function show_question($id)
{
    // Récupérer la question avec ses détails
    $question = DB::table('question')
        ->join('module', 'question.id_module', '=', 'module.id_module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->select(
            'question.id_question',
            'question.ennonce',
            'question.reponse_correcte',
            'question.choix1', 
            'question.choix2',
            'question.choix3',
            'question.note',
            'question.niveau',
            'question.duree_max',
            'module.nom_module',
            'module_classe.nom_classe'
        )
        ->where('question.id_question', $id)
        ->first();

    // Vérifier si la question existe
    if (!$question) {
        abort(404, 'Question non trouvée');
    }

    // Retourner la vue avec les détails de la question
    return view('enseignant.show_question', compact('question'));
}
    public function getModulesParClasse(Request $request)
    {
        $classe = $request->query('classe');
        $enseignantId = auth()->user()->id;

        // Récupérer les modules assignés à l'enseignant pour la classe sélectionnée
        $modules = DB::table('module')
            ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
            ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
            ->where('module_enseignant.id_enseignant', $enseignantId)
            ->where('module_classe.nom_classe', $classe)
            ->select('module.id_module', 'module.nom_module')
            ->distinct()
            ->get();

        return response()->json($modules);
    }

    public function storeQuestion(Request $request)
    {
        // Récupérer l'enseignant connecté
        $enseignantId = auth()->user()->id;

        // Valider les données du formulaire
        $request->validate([
            'ennonce' => 'required|string',
            'reponse_correcte' => 'required|string',
            'choix1' => 'required|string',
            'choix2' => 'required|string',
            'choix3' => 'required|string',
            'note' => 'required|numeric|min:0',
            'niveau' => 'required|string',
            'duree_max' => 'required|integer|min:1',
            'id_module' => 'required|exists:module,id_module',
        ]);

        // Vérifier que le module appartient à l'enseignant
        $module = DB::table('module_enseignant')
            ->where('id_enseignant', $enseignantId)
            ->where('id_module', $request->id_module)
            ->first();

        if (!$module) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas ajouter une question à ce module.');
        }

        // Insérer la question dans la base de données
        DB::table('question')->insert([
            'ennonce' => $request->ennonce,
            'reponse_correcte' => $request->reponse_correcte,
            'choix1' => $request->choix1,
            'choix2' => $request->choix2,
            'choix3' => $request->choix3,
            'note' => $request->note,
            'niveau' => $request->niveau,
            'duree_max' => $request->duree_max,
            'id_module' => $request->id_module,
        ]);

        // Rediriger avec un message de succès
        return redirect()->route('enseignant.questions')->with('success', 'Question ajoutée avec succès.');
    }
    
    public function deleteQuestion($id)
    {
        // Vérifier si la question existe
        $question = DB::table('question')->where('id_question', $id)->first();

        if (!$question) {
            return redirect()->route('enseignant.questions')->with('error', 'Question non trouvée.');
        }

        // Supprimer la question
        DB::table('question')->where('id_question', $id)->delete();

        // Rediriger avec un message de succès
        return redirect()->route('enseignant.questions')->with('success', 'Question supprimée avec succès.');

    }
    

    public function editQuestion($id)
{
    // Récupérer la question avec les infos de module et classe
    $question = DB::table('question')
        ->select('question.*', 'module.nom_module', 'module_classe.nom_classe')
        ->join('module', 'question.id_module', '=', 'module.id_module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->where('question.id_question', $id)
        ->first();

    if (!$question) {
        return redirect()->route('enseignant.questions')
            ->with('error', 'Question introuvable');
    }

    return view('enseignant.editQuestion', compact('question'));
}

public function updateQuestion(Request $request, $id)
{
    try {
        // Log the incoming request data
        \Log::info('Update Question Request:', $request->all());
        
        $validated = $request->validate([
            'ennonce' => 'required|string|max:255',
            'reponse_correcte' => 'required|string|max:255',
            'choix1' => 'required|string|max:255',
            'choix2' => 'required|string|max:255',
            'choix3' => 'required|string|max:255',
            'note' => 'required|numeric|min:0|max:20',
            'niveau' => 'required|in:facile,moyen,difficile',
            'duree_max' => 'required|integer|min:1',
        ]);

        // Log validated data
        \Log::info('Validated data:', $validated);

        $updated = DB::table('question')
            ->where('id_question', $id)
            ->update([
                'ennonce' => $validated['ennonce'],
                'reponse_correcte' => $validated['reponse_correcte'],
                'choix1' => $validated['choix1'],
                'choix2' => $validated['choix2'],
                'choix3' => $validated['choix3'],
                'note' => $validated['note'],
                'niveau' => $validated['niveau'],
                'duree_max' => $validated['duree_max']
                // Removed updated_at as it doesn't exist in the table
            ]);

        // Log the update result
        \Log::info('Update result:', ['updated' => $updated, 'id' => $id]);

        if (!$updated) {
            \Log::warning('No records were updated for question ID: ' . $id);
            return back()
                ->with('error', 'Aucune modification n\'a été effectuée')
                ->withInput();
        }

        return redirect()
            ->route('enseignant.questions')
            ->with('success', 'Question modifiée avec succès');

    } catch (\Exception $e) {
        \Log::error('Error updating question:', [
            'id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return back()
            ->with('error', 'Une erreur est survenue lors de la modification: ' . $e->getMessage())
            ->withInput();
    }
}
public function dashboard()
{
    $enseignantId = auth()->user()->id;

    // Récupérer les modules enseignés par l'enseignant
    $modules = DB::table('module_enseignant')
        ->join('module', 'module_enseignant.id_module', '=', 'module.id_module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->where('module_enseignant.id_enseignant', $enseignantId)
        ->select('module.id_module', 'module.nom_module','module_classe.nom_classe')
        ->get();

    $statistiques = [];

    foreach ($modules as $module) {
        // Calcul du nombre de tests créés pour chaque module
        $testsCrees = DB::table('test')
            ->where('id_module', $module->id_module)
            ->count();

        // Calcul du nombre de tests passés pour chaque module
        $testsPasses = DB::table('historique')
            ->whereIn('id_test', DB::table('test')
                ->where('id_module', $module->id_module)
                ->pluck('id'))
            ->count();

        // Calcul du nombre de tests réussis pour chaque module
        $testsReussis = DB::table('historique')
            ->whereIn('id_test', DB::table('test')
                ->where('id_module', $module->id_module)
                ->pluck('id'))
            ->where('validation', true)
            ->count();

        // Calcul du pourcentage de réussite
        $pourcentageReussite = $testsPasses > 0 ? round(($testsReussis / $testsPasses) * 100, 2) : 0;

        // Ajouter les statistiques pour ce module
        $statistiques[] = [
            'nom_module' => $module->nom_module,
            'nom_classe' => $module->nom_classe,
            'testsCrees' => $testsCrees,
            'testsPasses' => $testsPasses,
            'testsReussis' => $testsReussis,
            'pourcentageReussite' => $pourcentageReussite,
        ];
    }

    // Retourner les données à la vue
    return view('enseignant.dashboard', compact('statistiques'));
    }

public function tests(Request $request)
{
    $enseignantId = auth()->user()->id;

    // Récupérer les modules assignés à l'enseignant
    $modules = DB::table('module')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->where('module_enseignant.id_enseignant', $enseignantId)
        ->select('module.id_module', 'module.nom_module')
        ->get();

    // Récupérer les classes associées aux modules de l'enseignant
    $classes = DB::table('module_classe')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->whereIn('module_classe.id_module', $modules->pluck('id_module'))
        ->select('classe.nom_classe')
        ->distinct()
        ->get();

    // Récupérer les groupes associés aux classes
    $groupes = DB::table('groupe')
        ->whereIn('nom_classe', $classes->pluck('nom_classe'))
        ->select('nom_groupe')
        ->distinct()
        ->get();

    // Construire la requête pour récupérer les tests
    $query = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->where('module_enseignant.id_enseignant', $enseignantId) // Filtrer par enseignant
        ->select(
            'test.*',
            'module.nom_module',
            'classe.nom_classe',
            'test.nom_groupe'
        );

    // Appliquer les filtres
    if ($request->filled('module')) {
        $query->where('test.id_module', $request->module);
    }

    if ($request->filled('classe')) {
        $query->where('classe.nom_classe', $request->classe);
    }

    if ($request->filled('groupe')) {
        $query->where('test.nom_groupe', $request->groupe);
    }

    // Récupérer les résultats filtrés
    $tests = $query->get();

    // Retourner la vue avec les données
    return view('enseignant.tests', compact('tests', 'modules', 'classes', 'groupes'));
}

    
public function createTest()
{
    $enseignantId = auth()->user()->id;

    // Récupérer les modules assignés à cet enseignant
    $modules = DB::table('module')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->where('module_enseignant.id_enseignant', $enseignantId)
        ->select('module.id_module', 'module.nom_module')
        ->get();

    // Récupérer les classes associées aux modules de l'enseignant
    $classes = DB::table('module_classe')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->whereIn('module_classe.id_module', $modules->pluck('id_module'))
        ->select('classe.nom_classe')
        ->distinct()
        ->get();

    // Récupérer les groupes associés aux classes
    $groupes = DB::table('groupe')
        ->whereIn('nom_classe', $classes->pluck('nom_classe'))
        ->select('nom_groupe')
        ->distinct()
        ->get();

    // Retourner la vue avec les données
    return view('enseignant.createTest', compact('modules', 'classes', 'groupes'));
}
 

    

public function storeTest(Request $request)
{
$request->validate([
    'id_module' => 'required|exists:module,id_module',
    'nom_classe' => 'required|exists:classe,nom_classe',
    'nom_groupe' => 'required|exists:groupe,nom_groupe',
    'niveau' => 'required|in:facile,moyen,difficile', // Utilisation de 'niveau' au lieu de 'difficulte'
    'debut' => 'required|date|after:now',
    'fin' => 'required|date|after:debut',
    'nom_test' => 'required|string|max:255',
]);

$enseignantId = auth()->user()->id;

// Vérifier que le module appartient à l'enseignant
$module = DB::table('module_enseignant')
    ->where('id_enseignant', $enseignantId)
    ->where('id_module', $request->id_module)
    ->first();

if (!$module) {
    return redirect()->back()->with('error', 'Vous ne pouvez pas créer un test pour ce module.');
}

// Définir les quotas de questions selon la difficulté
$quotas = [
    'facile' => ['facile' => 10, 'moyen' => 5, 'difficile' => 5],
    'moyen' => ['facile' => 5, 'moyen' => 10, 'difficile' => 5],
    'difficile' => ['facile' => 5, 'moyen' => 5, 'difficile' => 10],
];

$selectedQuotas = $quotas[$request->niveau]; // Utilisation de 'niveau'

// Récupérer les questions selon les quotas
$questions = collect();

foreach ($selectedQuotas as $niveau => $count) {
    $questionsByLevel = DB::table('question')
        ->where('id_module', $request->id_module)
        ->where('niveau', $niveau)
        ->inRandomOrder() // Sélection aléatoire
        ->limit($count)
        ->get();

    $questions = $questions->merge($questionsByLevel);
}

// Vérifier si le nombre total de questions est suffisant
if ($questions->count() < array_sum($selectedQuotas)) {
    return redirect()->back()->with('error', 'Pas assez de questions disponibles pour créer ce test.');
}

// Insérer le test dans la base de données
$testId = DB::table('test')->insertGetId([
    'id_module' => $request->id_module,
    'nom_groupe' => $request->nom_groupe, // Correction pour utiliser 'nom_groupe'
    'niveau' => $request->niveau, // Utilisation de 'niveau'
    'date_lancement' => $request->debut, // Correspond à 'debut'
    'date_expiration' => $request->fin, // Correspond à 'fin'
    'nom_test' => $request->nom_test,
     
]);



// Associer les questions au test
foreach ($questions as $question) {
    DB::table('question_test')->insert([
        'id_test' => $testId,
        'id_question' => $question->id_question,
    ]);
}

return redirect()->route('enseignant.tests')->with('success', 'Test créé avec succès.');
}

    public function getClassesByModule(Request $request)
{
    $classes = DB::table('module_classe')
        ->where('id_module', $request->module)
        ->select('nom_classe')
        ->distinct()
        ->get();

    return response()->json($classes);
}

public function getGroupesByClasse(Request $request)
{
    $groupes = DB::table('groupe')
        ->where('nom_classe', $request->classe)
        ->select('nom_groupe')
        ->get();

    return response()->json($groupes);
}
    
     

public function showTest($id)
{
    $test = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->where('test.id', $id)
        ->select('test.*', 'module.nom_module')
        ->first();

    if (!$test) {
        abort(404);
    }

    $questions = DB::table('question_test')
        ->join('question', 'question_test.id_question', '=', 'question.id_question')
        ->where('question_test.id_test', $id)
        ->select(
            'question.id_question',
            'question.ennonce',
            'question.reponse_correcte',
            'question.note'
        )
        ->get();

    return view('enseignant.show_test', compact('test', 'questions'));
}


//Modifier Un Test
public function editTest($id)
{
    $enseignantId = auth()->user()->id;

    // Récupérer uniquement les informations nécessaires du test
    $test = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->where('test.id', $id)
        ->select('test.id', 'test.nom_test', 'test.date_lancement', 'test.date_expiration', 'module.nom_module')
        ->first();

    if (!$test) {
        return redirect()->route('enseignant.tests')->with('error', 'Test non trouvé.');
    }

    return view('enseignant.edit_test', compact('test'));
}

public function updateTest(Request $request, $id)
{
    $request->validate([
        'nom_test' => 'required|string|max:255',
        'debut' => 'required|date',
        'fin' => 'required|date|after:debut',
    ]);

    // Vérifier que le test existe
    $test = DB::table('test')->where('id', $id)->first();
    if (!$test) {
        return redirect()->back()->with('error', 'Test non trouvé.');
    }

    // Mettre à jour uniquement les champs autorisés
    DB::table('test')
        ->where('id', $id)
        ->update([
            'nom_test' => $request->nom_test,
            'date_lancement' => $request->debut,
            'date_expiration' => $request->fin,
        ]);

    return redirect()->route('enseignant.tests')
        ->with('success', 'Test modifié avec succès.');
}





public function deleteTest($id_test)
{
    // Supprimer les questions associées au test
    DB::table('question_test')->where('id_test', $id_test)->delete();

    // Supprimer le test
    DB::table('test')->where('id', $id_test)->delete();

    //supprimer de la table historique
    DB::table('historique')->where('id_test', $id_test)->delete();


    return redirect()->route('enseignant.tests')->with('success', 'Test supprimé avec succès.');
}



public function consulterResultats()
{
    $enseignantId = auth()->user()->id;
    
    // Récupérer les tests de l'enseignant
    $tests = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->where('module_enseignant.id_enseignant', $enseignantId)
        ->select('test.*', 'module.nom_module')
        ->get();

    // Optimiser la requête pour les résultats
    $resultats = DB::table('historique')
        ->join('test', 'historique.id_test', '=', 'test.id')
        ->join('etudiant', 'historique.id_etudiant', '=', 'etudiant.id')
        ->join('users', 'etudiant.id', '=', 'users.id')
        ->whereIn('test.id', $tests->pluck('id'))
        ->select(
            'etudiant.id',
            'users.nom',
            'users.prenom',
            'test.id as test_id',
            'test.nom_test',
            'historique.score',
            'historique.date_test'
        )
        ->get()
        ->groupBy('test_id')
        ->map(function ($testGroup) {
            return $testGroup->groupBy('id');
        });

    // Récupérer les réponses avec le nouveau champ id_test
    $reponses = DB::table('question_test')
    ->join('question', 'question_test.id_question', '=', 'question.id_question')
    ->join('test', 'question_test.id_test', '=', 'test.id')
    ->join('historique', 'historique.id_test', '=', 'test.id')
    ->leftJoin(DB::raw('(SELECT * FROM reponse) as r'), function($join) {
        $join->on('r.id_question', '=', 'question.id_question')
            ->on('r.id_test', '=', 'test.id')
            ->on('r.id_etudiant', '=', 'historique.id_etudiant');
    })
    ->whereIn('test.id', $tests->pluck('id'))
    ->select(
        'test.id as test_id',
        'historique.id_etudiant',
        'question.id_question',
        'question.ennonce',
        'question.reponse_correcte',
        DB::raw('COALESCE(r.reponse_donnee, "null") as reponse_donnee'),
        DB::raw('COALESCE(CAST(r.duree_reponse AS CHAR), "--") as duree_reponse')
    )
    ->orderBy('test.id')
    ->orderBy('historique.id_etudiant')
    ->orderBy('question.id_question')
    ->get()
    ->groupBy(['test_id', 'id_etudiant']);

    return view('enseignant.resultats', compact('tests', 'resultats', 'reponses'));
}



public function exportResultats($testId)
{
    $test = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->where('test.id', $testId)
        ->first();

    $resultats = DB::table('historique')
        ->join('etudiant', 'historique.id_etudiant', '=', 'etudiant.id')
        ->join('users', 'etudiant.id', '=', 'users.id')
        ->where('historique.id_test', $testId)
        ->select(
            'users.nom',
            'users.prenom',
            'historique.score',
            DB::raw('CONCAT(historique.score, "/20") as note'),
            DB::raw('CASE WHEN historique.score >= 10 THEN "V" ELSE "NV" END as validation'),
            DB::raw('DATE_FORMAT(historique.date_test, "%Y-%m-%d %H:%i") as date_passation') // Format de date modifié
        )
        ->orderBy('users.nom')
        ->get();

    $filename = Str::slug($test->nom_test .' '.$test->nom_module  .'-resultats-') . '.csv';

    $headers = array(
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    );

    $callback = function() use ($resultats) {
        $file = fopen('php://output', 'w');
        fputs($file, "\xEF\xBB\xBF");
        
        fputcsv($file, ['Nom', 'Prénom', 'Date de passation', 'Note', 'Validation']);
        
        foreach($resultats as $resultat) {
            fputcsv($file, [
                $resultat->nom,
                $resultat->prenom,
                $resultat->date_passation, // La date sera au format YYYY-MM-DD HH:mm
                $resultat->note,
                $resultat->validation
            ]);
        }
        
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
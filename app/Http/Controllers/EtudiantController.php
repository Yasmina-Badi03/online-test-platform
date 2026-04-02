<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use Illuminate\Support\Facades\Mail;
use App\Mail\TestResultMail;

class EtudiantController extends Controller
{



    public function dashboard()
    {
        $etudiantId = auth()->user()->id;
    
        // Récupérer le groupe de l'étudiant
        $groupe = DB::table('etudiant')
            ->where('id', $etudiantId)
            ->value('nom_groupe');
    
        if (!$groupe) {
            return redirect()->route('etudiant.dashboard')->with('error', 'Groupe non trouvé pour cet étudiant.');
        }
    
        // Récupérer les tests disponibles pour le groupe de l'étudiant
        $testsDisponibles = DB::table('test')
            ->where('nom_groupe', $groupe)
            ->count();
    
        // Calcul des statistiques pour l'étudiant connecté
        $testsPasses = DB::table('historique')
            ->join('test', 'historique.id_test', '=', 'test.id') // Jointure pour ne compter que les tests existants
            ->where('historique.id_etudiant', $etudiantId)
            ->count();
    
        $testsReussis = DB::table('historique')
            ->join('test', 'historique.id_test', '=', 'test.id') // Jointure pour ne compter que les tests existants
            ->where('historique.id_etudiant', $etudiantId)
            ->where('historique.validation', 1)
            ->count();
    
        $testsEchoues = DB::table('historique')
            ->join('test', 'historique.id_test', '=', 'test.id') // Jointure pour ne compter que les tests existants
            ->where('historique.id_etudiant', $etudiantId)
            ->where('historique.validation', 0)
            ->count();
    
        $pourcentageReussite = $testsPasses > 0 ? round(($testsReussis / $testsPasses) * 100, 2) : 0;
    
        // Passer les données à la vue
        return view('etudiant.dashboard', [
            'testsDisponibles' => $testsDisponibles,
            'testsPasses' => $testsPasses,
            'testsReussis' => $testsReussis,
            'testsEchoues' => $testsEchoues,
            'pourcentageReussite' => $pourcentageReussite,
        ]);
    }







    public function listTests()
    {
        $etudiantId = auth()->user()->id;
    
        // Récupérer le groupe de l'étudiant
        $groupe = DB::table('etudiant')
            ->where('id', $etudiantId)
            ->value('nom_groupe');
    
        // Vérifier si le groupe a été trouvé
        if (!$groupe) {
            return redirect()->route('etudiant.dashboard')->with('error', 'Groupe non trouvé pour cet étudiant.');
        }
    
        // Récupérer les tests disponibles pour le groupe de l'étudiant
        $tests = DB::table('test')
            ->join('module', 'test.id_module', '=', 'module.id_module')
            ->leftJoin('historique', function ($join) use ($etudiantId) {
                $join->on('test.id', '=', 'historique.id_test')
                     ->where('historique.id_etudiant', '=', $etudiantId);
            })
            ->where('test.nom_groupe', $groupe) // Filtrer par le groupe de l'étudiant
            ->select(
                'test.id',
                'test.nom_test',
                'module.nom_module',
                'test.date_lancement',
                'test.date_expiration',
                'test.niveau',
                'historique.score as score', // Utiliser "score" au lieu de "resultat"
                'historique.validation', // Validation (0 ou 1)
                'historique.date_test' // Date de passation du test
            )
            ->orderBy('test.date_lancement', 'asc') // Trier par date de lancement
            ->get();
    
        return view('etudiant.tests', compact('tests'));
    }





    public function show($id_test)
    {
        // Récupérer les questions associées au test
        $questions = DB::table('question_test')
            ->join('question', 'question_test.id_question', '=', 'question.id_question')
            ->where('question_test.id_test', $id_test)
            ->select('question.id_question', 'question.ennonce', 'question.choix1', 'question.choix2', 'question.choix3', 'question.reponse_correcte')
            ->get();

        // Mélanger les choix pour chaque question
        foreach ($questions as $question) {
            $choices = [$question->choix1, $question->choix2, $question->choix3, $question->reponse_correcte];
            shuffle($choices);
            $question->shuffled_choices = $choices;
        }

        return view('etudiant.test_question', compact('questions', 'id_test'));
    }

    public function submit(Request $request, $id_test)
    {
        $answers = $request->input('answers', []);

        // Récupérer les questions du test
        $questions = DB::table('question_test')
            ->join('question', 'question_test.id_question', '=', 'question.id_question')
            ->where('question_test.id_test', $id_test)
            ->select('question.id_question', 'question.reponse_correcte', 'question.note')
            ->get();

        $score = 0;

        // Calculer le score
        foreach ($questions as $question) {
            if (isset($answers[$question->id_question]) && $answers[$question->id_question] == $question->reponse_correcte) {
                $score += $question->note;
            }
        }

        // Enregistrer le résultat dans la base de données
        DB::table('resultats')->insert([
            'id_test' => $id_test,
            'id_etudiant' => auth()->user()->id,
            'score' => $score,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('etudiant.tests')->with('success', 'Test soumis avec succès. Votre score est : ' . $score);
    }





public function showQuestion($id_test, $index)
{
    // Récupérer toutes les questions du test
    $questions = DB::table('question_test')
        ->join('question', 'question_test.id_question', '=', 'question.id_question')
        ->where('question_test.id_test', $id_test)
        ->select('question.id_question', 'question.ennonce', 'question.choix1', 'question.choix2', 'question.choix3', 'question.reponse_correcte', 'question.duree_max')
        ->get();

    // Vérifier si l'index est valide
    if ($index < 0 || $index >= $questions->count()) {
        return redirect()->route('etudiant.tests')->with('error', 'Index de question invalide.');
    }

    // Mélanger les choix pour la question actuelle
    $question = $questions[$index];
    $choices = [$question->choix1, $question->choix2, $question->choix3, $question->reponse_correcte];
    shuffle($choices);
    $question->shuffled_choices = $choices;

    return view('etudiant.test_question', [
        'question' => $question,
        'id_test' => $id_test,
        'currentQuestionIndex' => $index,
        'totalQuestions' => $questions->count(),
    ]);
}






public function submitQuestion(Request $request, $id_test, $index)
{
    $etudiantId = auth()->user()->id;
    $answers = $request->input('answers',[] );
    $startTime = session()->get("question_start_time_$id_test.$index");
    $endTime = now();
    $duration = $startTime ? $endTime->diffInSeconds($startTime) : 0; // Changé null par 0








// Vérifier si la date de fin du test est atteinte
    $test = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->where('test.id', $id_test)
        ->select('test.*', 'module.nom_module')
        ->first();

    if (now()->greaterThan($test->date_expiration)) {
        // Calculer le score final
        $score = $this->calculateFinalScore($id_test, $etudiantId);

        $validation = $score >= 12 ? 1 : 0;

        // Enregistrer dans la table historique
        DB::table('historique')->insert([
            'id_test' => $id_test,
            'id_etudiant' => $etudiantId,
            'score' => $score,
            'validation' => $score >= 12 ? 1 : 0,
            'date_test' => now()
        ]);
        // Nettoyer la session
        session()->forget("test_answers_$id_test");
        session()->forget("question_start_time_$id_test.$index");

        // Envoyer l'email avec les résultats
    try {
        $user = DB::table('users')
        ->where('id', $etudiantId)
        ->select('id', 'nom', 'prenom', 'email')
        ->first();
        Mail::to($user->email)->send(new TestResultMail(
            $user,
            $test->nom_test,
            $test->nom_module,
            $score,
            $validation,
            now()->format('d/m/Y H:i')
        ));
    } catch (\Exception $e) {
        \Log::error('Erreur envoi email résultat: ' . $e->getMessage());
    }

        // Rediriger vers la page des résultats avec un message
        return redirect()->route('etudiant.test.result', ['id_test' => $id_test])
                         ->with('message', 'La date de fin du test est atteinte. Les questions restantes ont été ignorées.');
    }




    // Récupérer la question actuelle
    $question = DB::table('question_test')
        ->join('question', 'question_test.id_question', '=', 'question.id_question')
        ->where('question_test.id_test', $id_test)
        ->select('question.*')
        ->get()[$index];

     // Vérifier si toutes les réponses correctes ont été sélectionnées
    $reponsesCorrectes = explode('--', $question->reponse_correcte);
    $allCorrectSelected = true;
    foreach ($reponsesCorrectes as $reponseCorrecte) {
        if (!in_array($reponseCorrecte, $answers)) {
            $allCorrectSelected = false;
            break;
        }
    }




    // Vérifier si aucune réponse incorrecte n'a été sélectionnée
    $noIncorrectSelected = true;
    foreach ($answers as $answer) {
        if (!in_array($answer, $reponsesCorrectes)) {
            $noIncorrectSelected = false;
            break;
        }
    }

     // Déterminer si la question est correcte
    $isCorrect = $allCorrectSelected && $noIncorrectSelected;

    // Stocker la réponse dans la table reponse
    DB::table('reponse')->updateOrInsert(
        [
            'id_etudiant' => $etudiantId,
            'id_question' => $question->id_question,
            'id_test' => $id_test,
        ],
        [
            'reponse_donnee' => implode('--', $answers), // Stocker les réponses sous forme de chaîne
            'correcte' => $isCorrect, // 1 si correct, 0 sinon
            'duree_reponse' => $duration ?: 0,        ]
    );


    // Stocker la réponse dans la session pour le calcul final
    $sessionAnswers = session()->get("test_answers_$id_test", []);
    $sessionAnswers[$index] = $answers; // Stocker toutes les réponses pour cette question
    session()->put("test_answers_$id_test", $sessionAnswers);

    // Passer à la question suivante ou terminer le test
    $nextIndex = $index + 1;
    $questions = DB::table('question_test')
        ->where('id_test', $id_test)
        ->count();

    if ($nextIndex < $questions) {
        // Enregistrer l'heure de début pour la prochaine question
        session()->put("question_start_time_$id_test.$nextIndex", now());
        return redirect()->route('etudiant.test.showQuestion', ['id_test' => $id_test, 'index' => $nextIndex]);
    } else {
       // Calculer le score final
    $score = $this->calculateFinalScore($id_test, $etudiantId);
    $validation = $score >= 12 ? 1 : 0;

    // Récupérer les informations du test
    $test = DB::table('test')
        ->join('module', 'test.id_module', '=', 'module.id_module')
        ->where('test.id', $id_test)
        ->select('test.nom_test', 'module.nom_module')
        ->first();

    // Enregistrer dans la table historique
    DB::table('historique')->updateOrInsert(
    [
        'id_test' => $id_test,
        'id_etudiant' => $etudiantId,
    ],
    [
        'score' => $score,
        'validation' => $validation,
        'date_test' => now(),
    ]
);

    // Envoyer l'email avec les résultats
    try {
        $user = DB::table('users')
        ->where('id', $etudiantId)
        ->select('id', 'nom', 'prenom', 'email')
        ->first();
        Mail::to($user->email)->send(new TestResultMail(
            $user,
            $test->nom_test,
            $test->nom_module,
            $score,
            $validation,
            now()->format('d/m/Y H:i')
        ));
    } catch (\Exception $e) {
        \Log::error('Erreur envoi email résultat: ' . $e->getMessage());
    }

    // Nettoyer la session
    session()->forget("test_answers_$id_test");
    session()->forget("question_start_time_$id_test.$index");

        return redirect()->route('etudiant.test.result', ['id_test' => $id_test, 'score' => $score]);
    }
}









// méthode pour calculer le score final
private function calculateFinalScore($id_test, $etudiantId)
{
    $score = 0;

    // Récupérer toutes les questions du test
    $questions = DB::table('question_test')
        ->join('question', 'question_test.id_question', '=', 'question.id_question')
        ->where('question_test.id_test', $id_test)
        ->select('question.id_question', 'question.note', 'question.reponse_correcte')
        ->get();

    // Récupérer les réponses de l'étudiant
    $reponses = DB::table('reponse')
        ->where('id_etudiant', $etudiantId)
        ->where('id_test', $id_test)
        ->select('id_question', 'correcte')
        ->get()
        ->keyBy('id_question');

   // Calculer le score
    foreach ($questions as $question) {
        // Vérifiez si une réponse existe pour cette question
        if (isset($reponses[$question->id_question])) {
            $reponse = $reponses[$question->id_question]; // Récupérer l'objet réponse
            if ($reponse->correcte) { // Vérifiez si la réponse est correcte
                $score += $question->note;
            }
        }
    }

    return $score;
}

public function skipQuestion(Request $request, $id_test, $index)
{
    $etudiantId = auth()->user()->id;

    // Stocker une réponse nulle (ignorée) dans la session
    $answers = session()->get("test_answers_$id_test", []);
    $answers[$index] = null; // Indiquer que la question est ignorée
    session()->put("test_answers_$id_test", $answers);

    // Passer à la question suivante ou terminer le test
    $nextIndex = $index + 1;
    $questionsCount = DB::table('question_test')
        ->where('id_test', $id_test)
        ->count();

    if ($nextIndex < $questionsCount) {
        return redirect()->route('etudiant.test.showQuestion', ['id_test' => $id_test, 'index' => $nextIndex]);
    } else {
    // Calculer le score final
        $score = $this->calculateFinalScore($id_test, $etudiantId);
        $validation = $score >= 12 ? 1 : 0;

        // Récupérer les informations du test
        $test = DB::table('test')
            ->join('module', 'test.id_module', '=', 'module.id_module')
            ->where('test.id', $id_test)
            ->select('test.nom_test', 'module.nom_module')
            ->first();

        // Enregistrer dans la table historique
        DB::table('historique')->insert([
            'id_test' => $id_test,
            'id_etudiant' => $etudiantId,
            'score' => $score,
            'validation' => $validation,
            'date_test' => now()
        ]);
        // Envoyer l'email avec les résultats
        try {
            $user = DB::table('users')
                ->where('id', $etudiantId)
                ->select('id', 'nom', 'prenom', 'email')
                ->first();
            Mail::to($user->email)->send(new TestResultMail(
                $user,
                $test->nom_test,
                $test->nom_module,
                $score,
                $validation,
                now()->format('d/m/Y H:i')
            ));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email résultat: ' . $e->getMessage());
        }

        // Nettoyer la session
        session()->forget("test_answers_$id_test");
        session()->forget("question_start_time_$id_test");

        // Rediriger vers la page des résultats
        return redirect()->route('etudiant.test.result', ['id_test' => $id_test, 'score' => $score]);
    }
}

public function showResult($id_test)
{
    $etudiantId = auth()->user()->id;

    // Récupérer les informations du test depuis la table historique
    $historique = DB::table('historique')
        ->where('id_test', $id_test)
        ->where('id_etudiant', $etudiantId)
        ->first();

    if (!$historique) {
        return redirect()->route('etudiant.tests')->with('error', 'Résultat introuvable pour ce test.');
    }

    // Récupérer les informations du test
    $test = DB::table('test')
        ->where('id', $id_test)
        ->select('nom_test', 'date_lancement', 'date_expiration')
        ->first();

    return view('etudiant.result', [
        'score' => $historique->score, // Utiliser "score" au lieu de "resultat"
        'validation' => $historique->validation,
        'date_test' => $historique->date_test,
        'test' => $test,
    ]);
}
}
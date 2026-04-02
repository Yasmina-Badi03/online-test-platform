<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Enseignant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeUserMail;
use App\Models\Groupe;


class AdminController extends Controller
{
     // Méthode pour afficher le formulaire d'ajout d'étudiant
     
    public function afficherFormulaireAjout()
    {
        // Récupérer les filières depuis la base de données
        $filieres = DB::table('filiere')->get();

        // Récupérer les classes depuis la base de données
        $classes = DB::table('classe')->get();

        // Récupérer les groupes depuis la base de données
        $groupes = DB::table('groupe')->get();

        // Retourner la vue avec les données
        return view('admin.ajouterEtudiant', compact('filieres', 'classes', 'groupes'));
    } 
     //  Méthode pour traiter la soumission du formulaire
    public function ajouterEtudiant(Request $request)
    {

        // Valider les données du formulaire
        $request->validate([
            'nom' => 'required|string|max:125',
            'prenom' => 'required|string|max:125',
            'email' => 'required|email|unique:users,email',
            'confirmEmail' => 'required|same:email',
            'telephone' => 'required|string|max:15',
            'password' => 'required|string|min:6|confirmed',
            'filiere' => 'required|string',
            'classe' => 'required|string',
            'groupe' => 'required|string',
        ]);

        // Insérer les données dans la table 'users'
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => bcrypt($request->password),
        ]);
        
        // Insérer les données dans la table 'etudiant'
        Etudiant::create([
            'id' => $user->id, // Utiliser l'ID de l'utilisateur comme clé primaire et clé étrangère
            'nom_groupe' => $request->groupe,
           
        ]);
        $password = $request->password;
        // Attribuer le rôle 'etudiant' à l'utilisateur
        $user->assignRole('etudiant');
        // Envoyer l'email
        Mail::to($user->email)->send(new WelcomeUserMail($user, $password));
        // Rediriger avec un message de succès
        return redirect()->route('admin.etudiants')->with('success', 'Étudiant ajouté avec succès ! et  Un email a été envoyé.');
    }
    
    public function dashboard()
    {
        $totalStudents = Etudiant::count();
        $totalTeachers = Enseignant::count();
        $totalDepartments = DB::table('filiere')->count();
        $totalModules = DB::table('module')->count();

        return view('admin.dashboard', compact('totalStudents', 'totalTeachers', 'totalDepartments', 'totalModules'));
    }

    public function gererEtudiants()
    {
        $etudiants = Etudiant::join('users', 'etudiant.id', '=', 'users.id')
            ->select('etudiant.nom_groupe as groupe', 'users.nom', 'users.prenom', 'users.email', 'users.telephone', 'etudiant.id')
            ->get();
         // Récupérer les filières depuis la base de données
        $filieres = DB::table('filiere')->select('nom_filiere')->get();

    
        return view('admin.etudiants', compact('etudiants', 'filieres'));
    }

    
    
public function gererModules()
{
    // Récupérer les modules avec leurs classes, filières et enseignants
    $modules = DB::table('module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->join('filiere', 'classe.nom_filiere', '=', 'filiere.nom_filiere') // Jointure pour la filière
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module') // Jointure pour l'enseignant
        ->join('users', 'module_enseignant.id_enseignant', '=', 'users.id') // Jointure pour récupérer les infos de l'enseignant
        ->select(
            'module.id_module',
            'module.nom_module',
            'classe.nom_classe',
            'filiere.nom_filiere as filiere',
            DB::raw("CONCAT(users.nom, ' ', users.prenom) as enseignant")
        )
        ->get();

    // Récupérer les classes depuis la base de données
    $classes = DB::table('classe')->select('nom_classe')->get();

    // Retourner la vue avec les modules et les classes
    return view('admin.modules', compact('modules', 'classes'));
}
    public function gererEnseignants()
    {
        $enseignants =Enseignant::join('users', 'enseignants.id', '=', 'users.id')
        ->select('enseignants.*', 'users.nom', 'users.prenom', 'users.email', 'users.telephone')
        ->get();

        return view('admin.enseignants', compact('enseignants'));
    }

    
    public function filtrerEtudiants(Request $request)
    {   
        // Construire la requête de base
        $query = Etudiant::join('users', 'etudiant.id', '=', 'users.id')
            ->join('groupe', 'etudiant.nom_groupe', '=', 'groupe.nom_groupe')
            ->join('classe', 'groupe.nom_classe', '=', 'classe.nom_classe')
            ->join('filiere', 'classe.nom_filiere', '=', 'filiere.nom_filiere')
            ->select(
                'etudiant.id',
                'users.Nom',
                'users.Prenom',
                'users.email',
                'users.telephone',
                'groupe.nom_groupe as groupe',
                'classe.nom_classe as classe',
                'filiere.nom_filiere as filiere'
            );
    
        // Appliquer le filtre par filière si fourni
        if ($request->filled('filiere')) {
            $query->where('filiere.nom_filiere', $request->filiere);
        }
    
        // Appliquer le filtre par classe si fourni
        if ($request->filled('classe')) {
            $query->where('classe.nom_classe', $request->classe);
        }
    
        // Exécuter la requête
        $etudiants = $query->get();

    
        // Retourner les étudiants trouvés
        return response()->json($etudiants);
    }

    
public function filtrerEnseignants(Request $request)
{
    // Construire la requête de base
    $query = Enseignant::join('users', 'enseignants.id', '=', 'users.id')
        ->select(
            'enseignants.id',
            'users.nom',
            'users.prenom',
            'users.email',
            'users.telephone',
            'enseignants.departement'
        );

    // Appliquer le filtre par département si fourni
    if ($request->filled('departement')) {
        $query->where('enseignants.departement', $request->departement);
    }

    // Exécuter la requête
    $enseignants = $query->get();

    // Vérifier si des enseignants ont été trouvés
    if ($enseignants->isEmpty()) {
        return response()->json(['message' => 'Aucun enseignant trouvé.'], 404);
    }

    // Retourner les enseignants trouvés
    return response()->json($enseignants);
}




    
    public function editEtudiant($id)
    {
        $etudiant = Etudiant::join('users', 'etudiant.id', '=', 'users.id')
            ->join('groupe', 'etudiant.nom_groupe', '=', 'groupe.nom_groupe')
            ->join('classe', 'groupe.nom_classe', '=', 'classe.nom_classe')
            ->where('etudiant.id', $id)
            ->select(
                'etudiant.id',
                'users.nom',
                'users.prenom',
                'users.email',
                'users.telephone',
                'etudiant.nom_groupe as groupe',
                'classe.nom_classe as classe'
            )
            ->firstOrFail();

        $classes = DB::table('classe')->select('nom_classe')->get();
        $groupes = Groupe::where('nom_classe', $etudiant->classe)->get();

        return view('admin.editEtudiant', compact('etudiant', 'classes', 'groupes'));
    }
    
    public function updateEtudiant(Request $request, $id)
{
    $request->validate([
        'nom' => 'required|string|max:125',
        'prenom' => 'required|string|max:125',
        'email' => 'required|email',
        'telephone' => 'required|string|max:15',
        'groupe' => 'required|string|max:50',
    ]);

    // Mettre à jour les informations dans la table 'users'
    $user = User::findOrFail($id);
    $user->update([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'telephone' => $request->telephone,
    ]);

    // Mettre à jour les informations dans la table 'etudiant'
    $etudiant = Etudiant::findOrFail($id);
    $etudiant->update([
        'nom_groupe' => $request->groupe,
    ]);

    return redirect()->route('admin.etudiants')->with('success', 'Étudiant mis à jour avec succès.');
}



    // Méthode pour supprimer un étudiant
        public function destroyEtudiant($id)
    {    $etudiant = Etudiant::findOrFail($id); // Trouver l'étudiant par son ID
        // Supprimer l'utilisateur associé
        $user = User::findOrFail($etudiant->id); // L'ID de l'étudiant est aussi l'ID de l'utilisateur
        $user->delete();

        $etudiant->delete();
       
      

        return redirect()->route('admin.etudiants')->with('success', 'Étudiant supprimé avec succès.');
    }

    public function afficherFormulaireAjoutEnseignant()
        {
            return view('admin.ajouterEnseignant');
        }


    public function ajouterEnseignant(Request $request)
        {
            $request->validate([
                'nom' => 'required|string|max:125',
                'prenom' => 'required|string|max:125',
                'email' => 'required|email|unique:users,email',
                'telephone' => 'required|string|max:15',
                'password' => 'required|string|min:6|confirmed',
                'departement' => 'required|string|max:125',
            ]);
           
            // Insérer les données dans la table 'users'
            $user = User::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'password' => bcrypt($request->password),
            ]);
        
            // Insérer les données dans la table 'enseignants'
            Enseignant::create([
                'id' => $user->id,
                'departement' => $request->departement,
            ]);
            $password = $request->password;
            // Envoyer l'email
            Mail::to($user->email)->send(new WelcomeUserMail($user, $password));
            // Attribuer le rôle 'enseignant' à l'utilisateurws
            $user->assignRole('enseignant');
            return redirect()->route('admin.enseignants')->with('success', 'Enseignant ajouté avec succès !');
        }




     
      
        public function editEnseignant($id)
        {
            $enseignant = Enseignant::join('users', 'enseignants.id', '=', 'users.id')
                ->where('enseignants.id', $id)
                ->select(
                    'enseignants.id',
                    'users.nom',
                    'users.prenom',
                    'users.email',
                    'users.telephone',
                    'enseignants.departement'
                )
                ->firstOrFail();

            // Liste des départements prédéfinis
            $departements = ['TRI', 'STIN'];

            return view('admin.editEnseignant', compact('enseignant', 'departements'));
        }

     
        public function updateEnseignant(Request $request, $id)
        {
            $request->validate([
                'nom' => 'required|string|max:125',
                'prenom' => 'required|string|max:125',
                'email' => 'required|email',
                'telephone' => 'required|string|max:15',
                'departement' => 'required|string|max:125',
            ]);

            // Mettre à jour les informations dans la table 'users'
            $enseignant = Enseignant::findOrFail($id);
            $user = User::findOrFail($enseignant->id);

            $user->update([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
            ]);

            // Mettre à jour les informations dans la table 'enseignants'
            $enseignant->update([
                'departement' => $request->departement,
            ]);

            return redirect()->route('admin.enseignants')->with('success', 'Enseignant mis à jour avec succès.');
        }
        public function destroyEnseignant($id)
        {
            $enseignant = Enseignant::findOrFail($id);
            $user = User::findOrFail($enseignant->id);
            $user->delete();
            $enseignant->delete();

            return redirect()->route('admin.enseignants')->with('success', 'Enseignant supprimé avec succès.');
        }
            
        
        
        
public function editModule($id)
{
    // Récupérer les informations du module
    $module = DB::table('module')
        ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
        ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
        ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
        ->join('users', 'module_enseignant.id_enseignant', '=', 'users.id')
        ->where('module.id_module', $id)
        ->select(
            'module.id_module',
            'module.nom_module',
            'classe.nom_classe',
            DB::raw("CONCAT(users.nom, ' ', users.prenom) as enseignant"),
            'users.id as id_enseignant'
        )
        ->first();

    // Vérifier si le module existe
    if (!$module) {
        return redirect()->route('admin.modules')->with('error', 'Module introuvable.');
    }

    // Récupérer toutes les classes
    $classes = DB::table('classe')->select('nom_classe')->get();

    // Récupérer tous les enseignants
    $enseignants = User::whereHas('roles', function ($query) {
        $query->where('name', 'enseignant');
    })->select('id', 'nom', 'prenom')->get();

    // Retourner la vue avec les données
    return view('admin.editModule', compact('module', 'classes', 'enseignants'));
}

        
    public function updateModule(Request $request, $id)
    {
        $request->validate([
            'nom_module' => 'required|string|max:255',
            'classe' => 'required|string',
            'enseignant' => 'required|integer',
        ]);

        // Mettre à jour le nom du module dans la table 'module'
        DB::table('module')->where('id_module', $id)->update([
            'nom_module' => $request->nom_module,
        ]);

        // Mettre à jour la classe associée dans la table 'module_classe'
        DB::table('module_classe')->where('id_module', $id)->update([
            'nom_classe' => $request->classe,
        ]);

        // Mettre à jour l'enseignant associé dans la table 'module_enseignant'
        DB::table('module_enseignant')->where('id_module', $id)->update([
            'id_enseignant' => $request->enseignant,
        ]);

        return redirect()->route('admin.modules')->with('success', 'Module mis à jour avec succès.');
    }
        
          
        public function destroyModule($id)
        {
            // Supprimer les relations dans la table 'module_enseignant'
            DB::table('module_enseignant')->where('id_module', $id)->delete();

            // Supprimer les relations dans la table 'module_classe'
            DB::table('module_classe')->where('id_module', $id)->delete();

            // Supprimer le module dans la table 'module'
            DB::table('module')->where('id_module', $id)->delete();

            // Rediriger avec un message de succès
            return redirect()->route('admin.modules')->with('success', 'Module supprimé avec succès.');
        }


                    
            public function createModule()
                {
                    $classes = DB::table('classe')->get();

                    // Récupérer les utilisateurs ayant le rôle "enseignant"
                    $enseignants = User::whereHas('roles', function ($query) {
                        $query->where('name', 'enseignant');
                    })->get();

                    return view('admin.createModule', compact('classes', 'enseignants'));
                }
            public function storeModule(Request $request)
            {
                // Valider les données du formulaire
                $request->validate([
                    'nom_module' => 'required|string|max:255',
                    'classe' => 'required|string',
                    'enseignant' => 'required|integer',
                ]);

                // Insérer le module dans la table 'module'
                $moduleId = DB::table('module')->insertGetId([
                    'nom_module' => $request->nom_module,
                ]);

                // Associer le module à la classe dans la table 'module_classe'
                DB::table('module_classe')->insert([
                    'id_module' => $moduleId,
                    'nom_classe' => $request->classe,
                ]);

                // Associer le module à l'enseignant dans la table 'module_enseignant'
                DB::table('module_enseignant')->insert([
                    'id_module' => $moduleId,
                    'id_enseignant' => $request->enseignant,
                ]);

                // Rediriger avec un message de succès
                return redirect()->route('admin.modules')->with('success', 'Module ajouté avec succès.');
            }
            // filtrer les modules par classe
            public function filtrerModules(Request $request)
            {
                // Construire la requête de base
                $query = DB::table('module')
                    ->join('module_classe', 'module.id_module', '=', 'module_classe.id_module')
                    ->join('classe', 'module_classe.nom_classe', '=', 'classe.nom_classe')
                    ->join('filiere', 'classe.nom_filiere', '=', 'filiere.nom_filiere')
                    ->join('module_enseignant', 'module.id_module', '=', 'module_enseignant.id_module')
                    ->join('users', 'module_enseignant.id_enseignant', '=', 'users.id')
                    ->select(
                        'module.nom_module as module',
                        'classe.nom_classe as classe',
                        'filiere.nom_filiere as filiere',
                        DB::raw("CONCAT(users.nom, ' ', users.prenom) as enseignant")
                    );
        
                // Appliquer le filtre par classe si fourni
                if ($request->filled('classe')) {
                    $query->where('classe.nom_classe', $request->classe);
                }
        
                // Exécuter la requête
                $modules = $query->get();
        
                // Vérifier si des modules ont été trouvés
                if ($modules->isEmpty()) {
                    return response()->json(['message' => 'Aucun module trouvé.'], 404);
                }
        
                // Retourner les modules trouvés
                return response()->json($modules);
            }
        
        public function getClassesParFiliere(Request $request)
        {
            $classes = DB::table('classe')
                ->where('nom_filiere', $request->filiere)
                ->select('nom_classe')
                ->get();

            return response()->json($classes);
        }
        
      
        public function getGroupesParClasse(Request $request)
        {
            if (!$request->has('classe')) {
                return response()->json(['error' => 'Classe non spécifiée'], 400);
            }

            $groupes = DB::table('groupe')
                ->where('nom_classe', $request->classe)
                ->select('nom_groupe')
                ->get();

            return response()->json($groupes);
        }
                    
         }


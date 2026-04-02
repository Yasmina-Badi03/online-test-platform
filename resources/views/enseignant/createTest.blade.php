
@extends('enseignant.layout')

@section('content')
<div class="container mt-5">
    

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('enseignant.tests.store') }}" class="p-4 shadow rounded bg-light">
        <h1 class="text-center mb-4" style="color: #333; font-weight: bold;">Créer un Test</h1>
        @csrf

        <!-- Nom du test -->
        <div class="form-group mb-4">
            <label for="nom_test" class="form-label">
                <i class="fas fa-file-alt me-2"></i>Nom du Test
            </label>
            <input type="text" id="nom_test" name="nom_test" class="form-control" required 
                   placeholder="Entrez le nom du test">
        </div>

        <!-- Sélection du module -->
        <div class="form-group mb-4">
            <label for="id_module" class="form-label">
                <i class="fas fa-book me-2"></i>Module
            </label>
            <select id="id_module" name="id_module" class="form-select" required>
                <option value="">-- Sélectionnez un module --</option>
                @foreach ($modules as $module)
                    <option value="{{ $module->id_module }}">{{ $module->nom_module }}</option>
                @endforeach
            </select>
        </div>

        <!-- Sélection de la classe -->
        <div class="form-group mb-4">
            <label for="nom_classe" class="form-label">
                <i class="fas fa-users me-2"></i>Classe
            </label>
            <select id="nom_classe" name="nom_classe" class="form-select" required>
                <option value="">-- Sélectionnez une classe --</option>
            </select>
        </div>

        <!-- Sélection du groupe -->
        <div class="form-group mb-4">
            <label for="nom_groupe" class="form-label">
                <i class="fas fa-user-friends me-2"></i>Groupe
            </label>
            <select id="nom_groupe" name="nom_groupe" class="form-select" required>
                <option value="">-- Sélectionnez un groupe --</option>
            </select>
        </div>

        <!-- Difficulté -->
        <div class="form-group mb-4">
            <label for="niveau" class="form-label">
                <i class="fas fa-tasks me-2"></i>Difficulté
            </label>
            <select id="niveau" name="niveau" class="form-select" required>
                <option value="">-- Sélectionnez une difficulté --</option>
                <option value="facile">Facile</option>
                <option value="moyen">Moyen</option>
                <option value="difficile">Difficile</option>
            </select>
        </div>

        <!-- Début -->
        <div class="form-group mb-4">
            <label for="debut" class="form-label">
                <i class="fas fa-calendar-alt me-2"></i>Début
            </label>
            <input type="datetime-local" id="debut" name="debut" class="form-control" required>
        </div>

        <!-- Fin -->
        <div class="form-group mb-4">
            <label for="fin" class="form-label">
                <i class="fas fa-calendar-check me-2"></i>Fin
            </label>
            <input type="datetime-local" id="fin" name="fin" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-dark w-100">
            <i class="fas fa-plus-circle me-2"></i>Créer le Test
        </button>
    </form>

    <script>
        // Charger les classes en fonction du module sélectionné
        document.getElementById('id_module').addEventListener('change', function () {
            const moduleId = this.value;

            fetch(`/classes-par-module?module=${moduleId}`)
                .then(response => response.json())
                .then(data => {
                    const classeSelect = document.getElementById('nom_classe');
                    classeSelect.innerHTML = '<option value="">-- Sélectionnez une classe --</option>';

                    data.forEach(classe => {
                        const option = document.createElement('option');
                        option.value = classe.nom_classe;
                        option.textContent = classe.nom_classe;
                        classeSelect.appendChild(option);
                    });

                    // Réinitialiser le champ des groupes
                    document.getElementById('nom_groupe').innerHTML = '<option value="">-- Sélectionnez un groupe --</option>';
                })
                .catch(error => console.error('Erreur lors du chargement des classes :', error));
        });

        // Charger les groupes en fonction de la classe sélectionnée
        document.getElementById('nom_classe').addEventListener('change', function () {
            const classe = this.value;

            fetch(`/groupes-par-classe?classe=${classe}`)
                .then(response => response.json())
                .then(data => {
                    const groupeSelect = document.getElementById('nom_groupe');
                    groupeSelect.innerHTML = '<option value="">-- Sélectionnez un groupe --</option>';

                    data.forEach(groupe => {
                        const option = document.createElement('option');
                        option.value = groupe.nom_groupe;
                        option.textContent = groupe.nom_groupe;
                        groupeSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Erreur lors du chargement des groupes :', error));
        });
    </script>
</div>
@endsection
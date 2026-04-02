@extends('enseignant.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <!-- En-tête de la carte -->
        <div class="card-header bg-secondary text-white text-center">
            <h3 class="mb-0">
                <i class="fas fa-plus-circle"></i> Ajouter une Nouvelle Question
            </h3>
        </div>

        <!-- Corps de la carte -->
        <div class="card-body">
            <form action="{{ route('enseignant.questions.store') }}" method="POST">
                @csrf

                <!-- Énoncé -->
                <div class="mb-4">
                    <label for="ennonce" class="form-label font-weight-bold">
                        <i class="fas fa-quote-left text-secondary"></i> Énoncé
                    </label>
                    <textarea class="form-control rounded-3 shadow-sm" id="ennonce" name="ennonce" rows="3" placeholder="Saisissez l'énoncé de la question" required></textarea>
                </div>

                <!-- Réponse correcte -->
                <div class="mb-4">
                    <label for="reponse_correcte" class="form-label font-weight-bold">
                        <i class="fas fa-check-circle text-success"></i> Réponse correcte
                    </label>
                    <input type="text" class="form-control rounded-3 shadow-sm" id="reponse_correcte" name="reponse_correcte" placeholder="Saisissez la réponse correcte" required>
                </div>

                <!-- Choix -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label for="choix1" class="form-label font-weight-bold">
                            <i class="fas fa-list-ul text-primary"></i> Choix 1
                        </label>
                        <input type="text" class="form-control rounded-3 shadow-sm" id="choix1" name="choix1" placeholder="Saisissez le premier choix" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label for="choix2" class="form-label font-weight-bold">
                            <i class="fas fa-list-ul text-primary"></i> Choix 2
                        </label>
                        <input type="text" class="form-control rounded-3 shadow-sm" id="choix2" name="choix2" placeholder="Saisissez le deuxième choix" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label for="choix3" class="form-label font-weight-bold">
                            <i class="fas fa-list-ul text-primary"></i> Choix 3
                        </label>
                        <input type="text" class="form-control rounded-3 shadow-sm" id="choix3" name="choix3" placeholder="Saisissez le troisième choix" required>
                    </div>
                </div>

                <!-- Note -->
                <div class="mb-4">
                    <label for="note" class="form-label font-weight-bold">
                        <i class="fas fa-star text-warning"></i> Note
                    </label>
                    <input type="number" class="form-control rounded-3 shadow-sm" id="note" name="note" step="0.01" placeholder="Saisissez la note" required>
                </div>

                <!-- Niveau -->
                <div class="mb-4">
                    <label for="niveau" class="form-label font-weight-bold">
                        <i class="fas fa-level-up-alt text-info"></i> Niveau
                    </label>
                    <select class="form-select rounded-3 shadow-sm" id="niveau" name="niveau" required>
                        <option value="">-- Sélectionnez le niveau --</option>
                        <option value="facile">Facile</option>
                        <option value="moyen">Moyen</option>
                        <option value="difficile">Difficile</option>
                    </select>
                </div>

                <!-- Durée maximale -->
                <div class="mb-4">
                    <label for="duree_max" class="form-label font-weight-bold">
                        <i class="fas fa-clock text-danger"></i> Durée maximale (en secondes)
                    </label>
                    <input type="number" class="form-control rounded-3 shadow-sm" id="duree_max" name="duree_max" placeholder="Saisissez la durée maximale" required>
                </div>

                <!-- Classe -->
                <div class="mb-4">
                    <label for="classe" class="form-label font-weight-bold">
                        <i class="fas fa-school text-primary"></i> Classe
                    </label>
                    <select class="form-select rounded-3 shadow-sm" id="classe" name="classe" required>
                        <option value="">-- Sélectionnez une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->nom_classe }}">{{ $classe->nom_classe }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Module -->
                <div class="mb-4">
                    <label for="id_module" class="form-label font-weight-bold">
                        <i class="fas fa-book text-secondary"></i> Module
                    </label>
                    <select class="form-select rounded-3 shadow-sm" id="id_module" name="id_module" required>
                        <option value="">-- Sélectionnez un module --</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->id_module }}">{{ $module->nom_module }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Bouton Ajouter -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-check"></i> Ajouter la Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const classeSelect = document.getElementById("classe");
        const moduleSelect = document.getElementById("id_module");

        classeSelect.addEventListener("change", function () {
            const selectedClasse = this.value;

            // Réinitialiser le champ "Module"
            moduleSelect.innerHTML = '<option value="">-- Sélectionnez un module --</option>';

            if (selectedClasse) {
                // Effectuer une requête AJAX pour récupérer les modules associés à la classe
                fetch(`/enseignant/modules-par-classe?classe=${selectedClasse}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            data.forEach(module => {
                                const option = document.createElement("option");
                                option.value = module.id_module;
                                option.textContent = module.nom_module;
                                moduleSelect.appendChild(option);
                            });
                        } else {
                            alert("Aucun module trouvé pour cette classe.");
                        }
                    })
                    .catch(error => {
                        console.error("Erreur lors du chargement des modules :", error);
                    });
            }
        });
    });
</script>

@endsection
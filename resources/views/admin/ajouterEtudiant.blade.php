
@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12"> <!-- Réduction de la largeur -->
            <div class="card shadow-lg border-0">
                <!-- En-tête de la carte -->
                <div class="card-header bg-secondary text-white text-center">
                    <h3 class="mb-0">
                        <i class="fas fa-user-plus"></i> Ajouter un Nouvel Étudiant
                    </h3>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="studentForm" method="POST" action="{{ route('admin.ajouterEtudiant.submit') }}">
                        @csrf

                        <!-- Nom -->
                        <div class="mb-4">
                            <label for="nom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i>&nbsp; Nom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="nom" name="nom" placeholder="Saisissez le nom" required>
                        </div>

                        <!-- Prénom -->
                        <div class="mb-4">
                            <label for="prenom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i> &nbsp;Prénom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="prenom" name="prenom" placeholder="Saisissez le prénom" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label font-weight-bold">
                                <i class="fas fa-envelope text-success"></i>&nbsp; E-mail
                            </label>
                            <input type="email" class="form-control rounded-3 shadow-sm" id="email" name="email" placeholder="Saisissez l'adresse e-mail" required>
                        </div>

                        <!-- Confirmation Email -->
                        <div class="mb-4">
                            <label for="confirmEmail" class="form-label font-weight-bold">
                                <i class="fas fa-envelope text-success"></i>&nbsp; Confirmez l'adresse e-mail
                            </label>
                            <input type="email" class="form-control rounded-3 shadow-sm" id="confirmEmail" name="confirmEmail" placeholder="Confirmez l'adresse e-mail" required>
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label font-weight-bold">
                                <i class="fas fa-phone text-info"></i>&nbsp; Téléphone
                            </label>
                            <input type="tel" class="form-control rounded-3 shadow-sm" id="telephone" name="telephone" placeholder="Saisissez le numéro de téléphone" required>
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-4">
                            <label for="password" class="form-label font-weight-bold">
                                <i class="fas fa-lock text-danger"></i> &nbsp; Mot de passe
                            </label>
                            <input type="password" class="form-control rounded-3 shadow-sm" id="password" name="password" placeholder="Saisissez le mot de passe" required>
                        </div>

                        <!-- Confirmation Mot de passe -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label font-weight-bold">
                                <i class="fas fa-lock text-danger"></i> &nbsp; Confirmez le mot de passe
                            </label>
                            <input type="password" class="form-control rounded-3 shadow-sm" id="password_confirmation" name="password_confirmation" placeholder="Confirmez le mot de passe" required>
                        </div>

                        <!-- Filière -->
                        <div class="mb-4">
                            <label for="filiere" class="form-label font-weight-bold">
                                <i class="fas fa-book text-secondary"></i> &nbsp;Sélectionner la filière
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="filiere" name="filiere" required>
                                <option value="">-- Sélectionnez une filière --</option>
                                @foreach($filieres as $filiere)
                                    <option value="{{ $filiere->nom_filiere }}">{{ $filiere->nom_filiere }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Classe -->
                        <div class="mb-4">
                            <label for="classe" class="form-label font-weight-bold">
                                <i class="fas fa-chalkboard text-secondary"></i> &nbsp;Sélectionner une classe
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="classe" name="classe" disabled required>
                                <option value="">-- Sélectionnez une classe --</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->nom_classe }}">{{ $classe->nom_classe }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Groupe -->
                        <div class="mb-4">
                            <label for="groupe" class="form-label font-weight-bold">
                                <i class="fas fa-users text-secondary"></i> &nbsp;Sélectionner un groupe
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="groupe" name="groupe" disabled required>
                                <option value="">-- Sélectionnez un groupe --</option>
                                @foreach($groupes as $groupe)
                                    <option value="{{ $groupe->nom_groupe }}">{{ $groupe->nom_groupe }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bouton Ajouter -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-check"></i> Ajouter l'Étudiant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const filiereSelect = document.getElementById("filiere");
        const classeSelect = document.getElementById("classe");
        const groupeSelect = document.getElementById("groupe");

        const data = {
            classes: @json($classes->groupBy('nom_filiere')),
            groupes: @json($groupes->groupBy('nom_classe'))
        };

        classeSelect.disabled = true;
        groupeSelect.disabled = true;

        filiereSelect.addEventListener("change", function () {
            const selectedFiliere = filiereSelect.value;

            if (selectedFiliere && data.classes[selectedFiliere]) {
                classeSelect.disabled = false;
                groupeSelect.disabled = true;
                groupeSelect.innerHTML = "<option value=''>-- Sélectionnez un groupe --</option>";

                classeSelect.innerHTML = "<option value=''>-- Sélectionnez une classe --</option>";
                data.classes[selectedFiliere].forEach(classe => {
                    const option = document.createElement("option");
                    option.value = classe.nom_classe;
                    option.textContent = classe.nom_classe;
                    classeSelect.appendChild(option);
                });
            } else {
                classeSelect.disabled = true;
                groupeSelect.disabled = true;
                classeSelect.innerHTML = "<option value=''>-- Sélectionnez une classe --</option>";
                groupeSelect.innerHTML = "<option value=''>-- Sélectionnez un groupe --</option>";
            }
        });

        classeSelect.addEventListener("change", function () {
            const selectedClasse = classeSelect.value;

            if (selectedClasse && data.groupes[selectedClasse]) {
                groupeSelect.disabled = false;

                groupeSelect.innerHTML = "<option value=''>-- Sélectionnez un groupe --</option>";
                data.groupes[selectedClasse].forEach(groupe => {
                    const option = document.createElement("option");
                    option.value = groupe.nom_groupe;
                    option.textContent = groupe.nom_groupe;
                    groupeSelect.appendChild(option);
                });
            } else {
                groupeSelect.disabled = true;
                groupeSelect.innerHTML = "<option value=''>-- Sélectionnez un groupe --</option>";
            }
        });
    });
</script>
@endsection

@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12"> <!-- Réduction de la largeur -->
            <div class="card shadow-lg border-0">
                <!-- En-tête de la carte -->
                <div class="card-header bg-secondary text-white d-flex align-items-center justify-content-between">
                    <a href="{{ route('admin.etudiants') }}" class="btn-return">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h3 class="mb-0 mx-auto text-center">
                        <i class="fas fa-user-edit"></i> Modifier Étudiant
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

                    <form action="{{ route('admin.etudiants.update', $etudiant->id) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Nom -->
                        <div class="mb-4">
                            <label for="nom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i>&nbsp; Nom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="nom" name="nom" value="{{ $etudiant->nom }}" required>
                            <div class="invalid-feedback">Veuillez entrer le nom.</div>
                        </div>

                        <!-- Prénom -->
                        <div class="mb-4">
                            <label for="prenom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i>&nbsp; Prénom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="prenom" name="prenom" value="{{ $etudiant->prenom }}" required>
                            <div class="invalid-feedback">Veuillez entrer le prénom.</div>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label font-weight-bold">
                                <i class="fas fa-envelope text-success"></i>&nbsp; Email
                            </label>
                            <input type="email" class="form-control rounded-3 shadow-sm" id="email" name="email" value="{{ $etudiant->email }}" required>
                            <div class="invalid-feedback">Veuillez entrer une adresse email valide.</div>
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label font-weight-bold">
                                <i class="fas fa-phone text-info"></i>&nbsp; Téléphone
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="telephone" name="telephone" value="{{ $etudiant->telephone }}" required>
                            <div class="invalid-feedback">Veuillez entrer un numéro de téléphone valide.</div>
                        </div>

                        <!-- Classe -->
                        <div class="mb-4">
                            <label for="classe" class="form-label font-weight-bold">
                                <i class="fas fa-chalkboard text-secondary"></i>&nbsp; Classe
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="classe" name="classe" required>
                                <option value="">-- Sélectionnez une classe --</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->nom_classe }}" {{ $etudiant->classe == $classe->nom_classe ? 'selected' : '' }}>
                                        {{ $classe->nom_classe }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner une classe.</div>
                        </div>

                        <!-- Groupe -->
                        <div class="mb-4">
                            <label for="groupe" class="form-label font-weight-bold">
                                <i class="fas fa-users text-secondary"></i>&nbsp; Groupe
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="groupe" name="groupe" required>
                                <option value="">-- Sélectionnez un groupe --</option>
                                @foreach($groupes as $groupe)
                                    <option value="{{ $groupe->nom_groupe }}" {{ $etudiant->groupe == $groupe->nom_groupe ? 'selected' : '' }}>
                                        {{ $groupe->nom_groupe }}
                                    </option>
                                @endforeach
                            </select>

                           
                        </div>

                        <!-- Bouton Enregistrer -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Mettre à jour les groupes lorsque la classe change
        $('#classe').change(function () {
            const classe = $(this).val();

            // Réinitialiser le menu déroulant des groupes
            $('#groupe').html('<option value="">-- Sélectionnez un groupe --</option>');

            if (classe) {
                $.ajax({
                    url: "{{ route('admin.groupes.parClasse') }}", // Route pour récupérer les groupes
                    method: "GET",
                    data: { classe: classe },
                    success: function (data) {
                        // Ajouter les groupes reçus au champ Groupe
                        data.forEach(groupe => {
                            $('#groupe').append(`<option value="${groupe.nom_groupe}">${groupe.nom_groupe}</option>`);
                        });
                    },
                    error: function (xhr) {
                        console.error('Erreur lors du chargement des groupes :', xhr.responseText);
                    }
                });
            }
        });

        // Chargement initial des groupes pour la classe actuelle
        const initialClasse = $('#classe').val();
        const selectedGroupe = "{{ $etudiant->groupe }}";

        if (initialClasse) {
            $.ajax({
                url: "{{ route('admin.groupes.parClasse') }}", // Route pour récupérer les groupes
                method: "GET",
                data: { classe: initialClasse },
                success: function (data) {
                    // Réinitialiser le champ Groupe
                    $('#groupe').html('<option value="">-- Sélectionnez un groupe --</option>');
                    data.forEach(groupe => {
                        const selected = (groupe.nom_groupe === selectedGroupe) ? 'selected' : '';
                        $('#groupe').append(`<option value="${groupe.nom_groupe}" ${selected}>${groupe.nom_groupe}</option>`);
                    });
                },
                error: function (xhr) {
                    console.error('Erreur lors du chargement initial des groupes :', xhr.responseText);
                }
            });
        }

        // Validation Bootstrap
        (function () {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    });
</script>
<style>
    .btn-return {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    color: #495057;
    text-decoration: none;
    transition: all 0.2s ease;
    background: #f8f9fa;
}

.btn-return:hover {
    background: #e9ecef;
    color: #212529;
    text-decoration: none;
}
</style>
@endsection
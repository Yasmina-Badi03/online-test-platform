
@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <!-- En-tête de la carte -->
        <div class="card-header bg-secondary text-white text-center">
            <h3 class="mb-0">
                <i class="fas fa-user-plus"></i> Ajouter un Nouvel Enseignant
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

            <form id="enseignantForm" method="POST" action="{{ route('admin.enseignants.ajouter.submit') }}">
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
                        <i class="fas fa-user text-primary"></i>&nbsp; Prénom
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
                        <i class="fas fa-lock text-danger"></i>&nbsp; Mot de passe
                    </label>
                    <input type="password" class="form-control rounded-3 shadow-sm" id="password" name="password" placeholder="Saisissez le mot de passe" required>
                </div>

                <!-- Confirmation Mot de passe -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label font-weight-bold">
                        <i class="fas fa-lock text-danger"></i>&nbsp; Confirmez le mot de passe
                    </label>
                    <input type="password" class="form-control rounded-3 shadow-sm" id="password_confirmation" name="password_confirmation" placeholder="Confirmez le mot de passe" required>
                </div>

                <!-- Département -->
                <div class="mb-4">
                    <label for="departement" class="form-label font-weight-bold">
                        <i class="fas fa-building text-secondary"></i>&nbsp; Département
                    </label>
                    <select id="departement" name="departement" class="form-select rounded-3 shadow-sm" required>
                        <option value="">-- Sélectionnez le département --</option>
                        <option value="TRI">TRI</option>
                        <option value="STIN">STIN</option>
                    </select>
                </div>

                <!-- Bouton Ajouter -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-check"></i> Ajouter l'Enseignant
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
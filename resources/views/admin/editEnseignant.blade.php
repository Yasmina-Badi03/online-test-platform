
@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-secondary text-white d-flex align-items-center justify-content-between">
                    <a href="{{ route('admin.enseignants') }}" class="btn-return">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h3 class="mb-0 mx-auto text-center">
                        <i class="fas fa-user-edit"></i> Modifier Enseignant
                    </h3>
                </div>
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

                    <form action="{{ route('admin.enseignants.update', $enseignant->id) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Nom -->
                        <div class="mb-4">
                            <label for="nom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i>&nbsp; Nom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="nom" name="nom" value="{{ $enseignant->nom }}" required>
                            <div class="invalid-feedback">Veuillez entrer le nom.</div>
                        </div>

                        <!-- Prénom -->
                        <div class="mb-4">
                            <label for="prenom" class="form-label font-weight-bold">
                                <i class="fas fa-user text-primary"></i>&nbsp; Prénom
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="prenom" name="prenom" value="{{ $enseignant->prenom }}" required>
                            <div class="invalid-feedback">Veuillez entrer le prénom.</div>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label font-weight-bold">
                                <i class="fas fa-envelope text-success"></i>&nbsp; Email
                            </label>
                            <input type="email" class="form-control rounded-3 shadow-sm" id="email" name="email" value="{{ $enseignant->email }}" required>
                            <div class="invalid-feedback">Veuillez entrer une adresse email valide.</div>
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label font-weight-bold">
                                <i class="fas fa-phone text-info"></i>&nbsp; Téléphone
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="telephone" name="telephone" value="{{ $enseignant->telephone }}" required>
                            <div class="invalid-feedback">Veuillez entrer un numéro de téléphone valide.</div>
                        </div>

                        <!-- Département -->
                        <div class="mb-4">
                            <label for="departement" class="form-label font-weight-bold">
                                <i class="fas fa-building text-secondary"></i>&nbsp; Département
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="departement" name="departement" required>
                                <option value="">-- Sélectionnez un département --</option>
                                @foreach($departements as $departement)
                                    <option value="{{ $departement }}" {{ $enseignant->departement == $departement ? 'selected' : '' }}>
                                        {{ $departement }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un département.</div>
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

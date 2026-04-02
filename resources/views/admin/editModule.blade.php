
@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-secondary text-white d-flex align-items-center justify-content-between">
                    <a href="{{ route('admin.modules') }}" class="btn-return">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h3 class="mb-0 mx-auto text-center">
                        <i class="fas fa-edit"></i> Modifier Module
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

                    <form action="{{ route('admin.modules.update', $module->id_module) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Nom du module -->
                        <div class="mb-4">
                            <label for="nom_module" class="form-label font-weight-bold">
                                <i class="fas fa-book text-primary"></i>&nbsp; Nom du Module
                            </label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="nom_module" name="nom_module" value="{{ $module->nom_module }}" required>
                            <div class="invalid-feedback">Veuillez entrer le nom du module.</div>
                        </div>

                        <!-- Classe -->
                        <div class="mb-4">
                            <label for="classe" class="form-label font-weight-bold">
                                <i class="fas fa-chalkboard text-secondary"></i>&nbsp; Classe
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="classe" name="classe" required>
                                <option value="">-- Sélectionnez une classe --</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->nom_classe }}" {{ $module->nom_classe == $classe->nom_classe ? 'selected' : '' }}>
                                        {{ $classe->nom_classe }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner une classe.</div>
                        </div>

                        <!-- Enseignant -->
                        <div class="mb-4">
                            <label for="enseignant" class="form-label font-weight-bold">
                                <i class="fas fa-user text-info"></i>&nbsp; Enseignant
                            </label>
                            <select class="form-select rounded-3 shadow-sm" id="enseignant" name="enseignant" required>
                                <option value="">-- Sélectionnez un enseignant --</option>
                                @foreach($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}" {{ $module->id_enseignant == $enseignant->id ? 'selected' : '' }}>
                                        {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un enseignant.</div>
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
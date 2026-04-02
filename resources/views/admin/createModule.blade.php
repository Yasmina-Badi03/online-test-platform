
@extends('admin.layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <!-- En-tête de la carte -->
        <div class="card-header bg-secondary text-white text-center">
            <h3 class="mb-0">
                <i class="fas fa-plus-circle"></i> &nbsp;Ajouter un Module
            </h3>
        </div>

        <!-- Corps de la carte -->
        <div class="card-body">
            <form action="{{ route('admin.modules.store') }}" method="POST">
                @csrf

                <!-- Nom du Module -->
                <div class="mb-4">
                    <label for="nom_module" class="form-label font-weight-bold">
                        <i class="fas fa-tag text-primary"></i>&nbsp; Nom du Module
                    </label>
                    <input type="text" class="form-control rounded-3 shadow-sm" id="nom_module" name="nom_module" placeholder="Saisissez le nom du module" required>
                </div>

                <!-- Classe -->
                <div class="mb-4">
                    <label for="classe" class="form-label font-weight-bold">
                        <i class="fas fa-chalkboard text-secondary"></i>&nbsp; Classe
                    </label>
                    <select id="classe" name="classe" class="form-select rounded-3 shadow-sm" required>
                        <option value="">-- Sélectionnez une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->nom_classe }}">{{ $classe->nom_classe }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Enseignant -->
                <div class="mb-4">
                    <label for="enseignant" class="form-label font-weight-bold">
                        <i class="fas fa-user-tie text-success"></i>&nbsp; Enseignant
                    </label>
                    <select id="enseignant" name="enseignant" class="form-select rounded-3 shadow-sm" required>
                        <option value="">-- Sélectionnez un enseignant --</option>
                        @foreach($enseignants as $enseignant)
                            <option value="{{ $enseignant->id }}">{{ $enseignant->Nom }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Bouton Ajouter -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-check"></i> Ajouter le Module
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
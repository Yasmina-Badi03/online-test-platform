@extends('enseignant.layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
        <div class="container mt-5">
    <div class="card shadow-lg border-0">
        <!-- En-tête de la carte -->
        <div class="card-header bg-secondary text-white text-center">
            <h3 class="mb-0">
                <i class="fas fa-edit"></i> Modification de la Question
            </h3>
             
        </div>

        <!-- Information Module et Classe -->
        <div class="card-body bg-light border-bottom">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="d-flex justify-content-around">
                        <div class="text-center">
                            <h6 class="font-weight-bold text-primary mb-1">
                                <i class="fas fa-book"></i> Module
                            </h6>
                            <p class="mb-0 small">{{ $question->nom_module }}</p>
                        </div>
                        <div class="text-center">
                            <h6 class="font-weight-bold text-secondary mb-1">
                                <i class="fas fa-school"></i> Classe
                            </h6>
                            <p class="mb-0 small">{{ $question->nom_classe }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <!-- Edit Form Card -->
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('enseignant.questions.update', $question->id_question) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Question Content -->
                        <div class="mb-4">
                            <h5 class="mb-3 text-primary">
                                <i class="fas fa-quote-left me-2"></i>Énoncé de la question
                            </h5>
                            <textarea 
                                class="form-control @error('ennonce') is-invalid @enderror" 
                                name="ennonce" 
                                rows="4" 
                                required>{{ old('ennonce', $question->ennonce) }}</textarea>
                            @error('ennonce')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Answer Section -->
                        <div class="bg-light p-4 rounded mb-4">
                            <h5 class="mb-3 text-primary">
                                <i class="fas fa-list-alt me-2"></i>Options de réponse
                            </h5>

                            <!-- Correct Answer -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-success">
                                    <i class="fas fa-check-circle me-2"></i>Réponse correcte
                                </label>
                                <input type="text" 
                                    class="form-control @error('reponse_correcte') is-invalid @enderror"
                                    name="reponse_correcte" 
                                    value="{{ old('reponse_correcte', $question->reponse_correcte) }}"
                                    required>
                                @error('reponse_correcte')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Choices -->
                            <div class="row">
                                @foreach(range(1, 3) as $i)
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-list-ul me-2"></i>Choix {{ $i }}
                                        </label>
                                        <input type="text" 
                                            class="form-control"
                                            name="choix{{ $i }}" 
                                            value="{{ old('choix'.$i, $question->{'choix'.$i}) }}"
                                            required>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Parameters Section -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold text-warning">
                                    <i class="fas fa-star me-2"></i>Note (sur 20)
                                </label>
                                <input type="number" 
                                    class="form-control @error('note') is-invalid @enderror"
                                    name="note" 
                                    value="{{ old('note', $question->note) }}"
                                    step="0.25" 
                                    min="0" 
                                    max="20"
                                    required>
                                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold text-info">
                                    <i class="fas fa-layer-group me-2"></i>Niveau de difficulté
                                </label>
                                <select class="form-select" name="niveau" required>
                                    @foreach(['facile', 'moyen', 'difficile'] as $niveau)
                                        <option value="{{ $niveau }}" 
                                            {{ old('niveau', $question->niveau) == $niveau ? 'selected' : '' }}>
                                            {{ ucfirst($niveau) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold text-danger">
                                    <i class="fas fa-clock me-2"></i>Durée (secondes)
                                </label>
                                <input type="number" 
                                    class="form-control"
                                    name="duree_max" 
                                    value="{{ old('duree_max', $question->duree_max) }}"
                                    min="1"
                                    required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="border-top pt-4 mt-4 text-end">
                            <a href="{{ route('enseignant.questions') }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            </button>
                        </div> 
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
}
.card-header {
    background-color: white;
    border-bottom: 1px solid #e3e6f0;
}
.form-control, .form-select {
    padding: 0.75rem 1rem;
    border: 1px solid #d1d3e2;
    border-radius: 0.35rem;
}
.form-control:focus, .form-select:focus {
    border-color: #bac8f3;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}
.btn {
    font-weight: 500;
    padding: 0.75rem 1.25rem;
    border-radius: 0.35rem;
}
.btn-primary {
    background-color: #4e73df;
    border: none;
}
.btn-primary:hover {
    background-color: #2e59d9;
    transform: translateY(-1px);
}
.bg-light {
    background-color: #f8f9fc !important;
}
textarea.form-control {
    min-height: 120px;
}
</style>
@endsection 
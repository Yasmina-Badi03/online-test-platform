@extends('enseignant.layout')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
                <h1 class="h3 mb-0 fw-bold">Gestion des Questions</h1>
                
        </div>
        <a href="{{ route('enseignant.questions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i>Ajouter une Question
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('enseignant.questions') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Module</label>
                    <select id="module" name="module" class="form-select">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->id_module }}" {{ request('module') == $module->id_module ? 'selected' : '' }}>
                                {{ $module->nom_module }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Classe</label>
                    <select id="classe" name="classe" class="form-select">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->nom_classe }}" {{ request('classe') == $classe->nom_classe ? 'selected' : '' }}>
                                {{ $classe->nom_classe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Questions Table -->
    @if($questions->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Aucune question n'a été trouvée pour les critères sélectionnés.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold">Énoncé</th>
                            <th class="fw-bold">Module</th>
                            <th class="fw-bold">Classe</th>
                            <th class="fw-bold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questions as $question)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ Str::limit($question->ennonce, 80, '...') }}</span>
                                </div>
                            </td>
                            <td>{{ $question->nom_module }}</td>
                            <td>{{ $question->nom_classe }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('enseignant.questions.show', $question->id_question) }}" 
                                       class="btn btn-outline-primary btn-sm"
                                       title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('enseignant.questions.edit', $question->id_question) }}" 
                                        class="btn btn-outline-warning btn-sm"
                                        title="Modifier">
                                            <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('enseignant.questions.delete', $question->id_question) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm"
                                                title="Supprimer"
                                                onclick="return confirm('Voulez-vous vraiment supprimer cette question ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<style>
.card {
    border: none;
    border-radius: 0.5rem;
}

.table th {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
}

.btn-outline-primary:hover, 
.btn-outline-danger:hover {
    transform: translateY(-1px);
    transition: transform 0.2s;
}

.form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.alert {
    border-radius: 0.5rem;
}
</style>
<script>
    document.getElementById('module').addEventListener('change', function () {
        const moduleId = this.value;

        // Mettre à jour les classes dynamiquement
        fetch(`/classes-par-module?module=${moduleId}`)
            .then(response => response.json())
            .then(data => {
                const classeSelect = document.getElementById('classe');
                classeSelect.innerHTML = '<option value="">Toutes les classes</option>'; // Réinitialiser les options
                data.forEach(classe => {
                    classeSelect.innerHTML += `<option value="${classe.nom_classe}">${classe.nom_classe}</option>`;
                });
            })
            .catch(error => console.error('Erreur lors de la récupération des classes :', error));
    });
</script>
@endsection
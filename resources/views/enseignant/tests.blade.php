@extends('enseignant.layout')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            
            <div>
                <h1 class="h3 mb-0 fw-bold">Liste des Tests</h1>
                
            </div>
        </div>
        <a href="{{ route('enseignant.tests.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Créer un Test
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
            <form method="GET" action="{{ route('enseignant.tests') }}" class="row g-3">
                <div class="col-md-3">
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
                <div class="col-md-3">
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
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Groupe</label>
                    <select id="groupe" name="groupe" class="form-select">
                        <option value="">Tous les groupes</option>
                        @foreach($groupes as $groupe)
                            <option value="{{ $groupe->nom_groupe }}" {{ request('groupe') == $groupe->nom_groupe ? 'selected' : '' }}>
                                {{ $groupe->nom_groupe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tests Table -->
    @if($tests->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Aucun test n'a été trouvé pour les critères sélectionnés.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                        
                            <th class="fw-bold">Test</th>
                            <th class="fw-bold">Module</th>
                            <th class="fw-bold">Classe</th>
                            <th class="fw-bold">Groupe</th>
                            <th class="fw-bold">Niveau</th>
                            <th class="fw-bold">Début</th>
                            <th class="fw-bold">Fin</th>
                            <th class="fw-bold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tests as $test)
                        <tr>
                           
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ $test->nom_test }}</span>
                                </div>
                            </td>
                            <td>{{ $test->nom_module }}</td>
                            <td>{{ $test->nom_classe }}</td>
                            <td>{{ $test->nom_groupe }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($test->niveau) }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($test->date_lancement)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($test->date_expiration)->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('enseignant.show_test', $test->id) }}" 
                                       class="btn btn-outline-primary btn-sm"
                                       title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('enseignant.test.edit', $test->id) }}" 
                                       class="btn btn-outline-warning btn-sm"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('enseignant.delete_test', $test->id) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm"
                                                title="Supprimer"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce test ?')">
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

        // Mettre à jour les classes
        fetch(`/classes-par-module?module=${moduleId}`)
            .then(response => response.json())
            .then(data => {
                const classeSelect = document.getElementById('classe');
                classeSelect.innerHTML = '<option value="">Toutes les classes</option>';
                data.forEach(classe => {
                    classeSelect.innerHTML += `<option value="${classe.nom_classe}">${classe.nom_classe}</option>`;
                });

                // Réinitialiser les groupes
                const groupeSelect = document.getElementById('groupe');
                groupeSelect.innerHTML = '<option value="">Tous les groupes</option>';
            });
    });

    document.getElementById('classe').addEventListener('change', function () {
        const classeName = this.value;

        // Mettre à jour les groupes
        fetch(`/groupes-par-classe?classe=${classeName}`)
            .then(response => response.json())
            .then(data => {
                const groupeSelect = document.getElementById('groupe');
                groupeSelect.innerHTML = '<option value="">Tous les groupes</option>';
                data.forEach(groupe => {
                    groupeSelect.innerHTML += `<option value="${groupe.nom_groupe}">${groupe.nom_groupe}</option>`;
                });
            });
    });
</script>


@endsection


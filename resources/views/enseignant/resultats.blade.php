@extends('enseignant.layout')

@section('content')
<div class="container-fluid px-4 py-4">
<div class="row justify-content-between align-items-center mb-4">
    <div class="col">
        <div class="d-flex align-items-center">
            <h2 class="h3 mb-0 fw-bold">Consultation des Résultats</h2>
        </div>
    </div>
    
    
</div>

<style>
.badge {
    font-size: 0.65rem;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.btn-primary:hover {
    transform: translateY(-1px);
    transition: transform 0.2s;
}
</style>


    @if($resultats->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Aucun résultat n'a été trouvé pour les critères sélectionnés.
        </div>
    @else

        @foreach($tests as $test)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-secondary">
                        <i class="fas fa-file-alt me-2"></i>{{ $test->nom_test }}
                        <span class="text-muted ms-2 text-secondary">| {{ $test->nom_module }}</span>
                    </h5>
                    <div>
                    <span class="badge bg-primary me-2">{{ isset($resultats[$test->id]) ? count($resultats[$test->id]) : 0 }} participants</span>                    <a href="{{ route('enseignant.export.resultats', $test->id) }}" 
                        class="btn btn-sm btn-outline-success">
                            <i class="fas fa-file-excel me-1"></i>Exporter
                        </a>
                    </div>
                </div>
            </div>
            
            @php
                $etudiantsTest = $resultats->where('test_id', $test->id);
            @endphp
            
            <div class="card-body">
                @if(isset($resultats[$test->id]))
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Score</th>
                                    <th>Date de passage</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($resultats[$test->id] as $etudiantId => $etudiantResultats)
                                @php
                                    $etudiant = $etudiantResultats[0];
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initials me-2">
                                                {{ substr($etudiant->nom, 0, 1) }}{{ substr($etudiant->prenom, 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $etudiant->nom }} {{ $etudiant->prenom }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @php
                                                $score = $etudiant->score;
                                                $scoreClass = $score >= 15 ? 'success' : ($score >= 12 ? 'warning' : 'danger');
                                            @endphp
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $scoreClass }}" 
                                                    role="progressbar" 
                                                    style="width: {{ ($score/20)*100 }}%" 
                                                    aria-valuenow="{{ $score }}" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="20">
                                                </div>
                                            </div>
                                            <span class="badge bg-{{ $scoreClass }}">{{ $score }}/20</span>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $etudiant->date_test ? \Carbon\Carbon::parse($etudiant->date_test)->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#reponses-{{ $test->id }}-{{ $etudiantId }}">
                                            <i class="fas fa-list-ul me-1"></i>Détails
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-0">
                                        <div class="collapse" id="reponses-{{ $test->id }}-{{ $etudiantId }}">
                                            <div class="p-3 bg-light">
                                                <table class="table table-sm mb-0">
                                                    <thead class="table-secondary">
                                                        <tr>
                                                            <th>Question</th>
                                                            <th>Réponse donnée</th>
                                                            <th>Réponse correcte</th>
                                                            <th>Durée</th>
                                                            <th>Statut</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($reponses[$test->id][$etudiantId] ?? [] as $reponse)
                                                        <tr>
                                                            <td class="small">{{ $reponse->ennonce }}</td>
                                                            <td class="small">{{ $reponse->reponse_donnee ?? 'Non répondue' }}</td>
                                                            <td class="small">{{ $reponse->reponse_correcte }}</td>
                                                            <td class="small">{{ $reponse->duree_reponse ?? 'N/A' }} sec</td>
                                                            <td>
                                                                @if($reponse->reponse_donnee === 'null')
                                                                    <span class="badge bg-secondary">Ignorée</span>
                                                                @elseif($reponse->reponse_donnee === $reponse->reponse_correcte)
                                                                    <span class="badge bg-success">Correcte</span>
                                                                @else
                                                                    <span class="badge bg-danger">Incorrecte</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>Aucun étudiant n'a encore passé ce test.
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    @endif
</div>

<style>
.avatar-initials {
    width: 35px;
    height: 35px;
    background-color: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #495057;
}

.progress {
    background-color: #e9ecef;
    border-radius: 10px;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}
</style>
@endsection
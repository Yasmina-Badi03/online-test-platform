@extends('enseignant.layout')

@section('content')
<div class="container py-4">
    <div class="card main-card">
        <div class="card-header custom-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-title">
                    <h1 class="h3 mb-0 text-white">
                        <i class="fas fa-file-alt me-2"></i>{{ $test->nom_test }}
                    </h1>
                    <small class="text-white-50">
                        <i class="fas fa-layer-group me-1"></i>{{ $test->nom_module }}
                    </small>
                </div>
               
            </div>
        </div>
        
        <div class="card-body custom-body">
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="info-panel">
                        <div class="panel-header">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            <h5 class="panel-title">Informations Générales</h5>
                        </div>
                        <div class="panel-content">
                            <div class="info-item">
                                <span class="info-label">Module</span>
                                <span class="info-value">{{ $test->nom_module }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Groupe</span>
                                <span class="info-value">{{ $test->nom_groupe }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Niveau</span>
                                <span class="level-badge {{ strtolower($test->niveau) }}">
                                    {{ ucfirst($test->niveau) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-panel">
                        <div class="panel-header">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <h5 class="panel-title">Planning</h5>
                        </div>
                        <div class="panel-content">
                            <div class="info-item">
                                <span class="info-label">Début</span>
                                <span class="info-value text-success">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($test->date_lancement)->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Fin</span>
                                <span class="info-value text-danger">
                                    <i class="far fa-calendar-times me-1"></i>
                                    {{ \Carbon\Carbon::parse($test->date_expiration)->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="questions-panel">
                <div class="panel-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-question-circle text-primary me-2"></i>
                        <h5 class="panel-title mb-0">Questions</h5>
                        <span class="questions-count">{{ $questions->count() }}</span>
                    </div>
                </div>

                @if($questions->isEmpty())
                    <div class="alert custom-alert">
                        <i class="fas fa-info-circle me-2"></i>Aucune question associée à ce test.
                    </div>
                @else
                    <div class="questions-list">
                        @foreach($questions as $index => $question)
                            <div class="question-item">
                                <div class="question-header">
                                    <div class="question-number">Q{{ $index + 1 }}</div>
                                    <div class="question-points">{{ $question->note ?? 1 }} pts</div>
                                </div>
                                <div class="question-content">
                                    <h6 class="question-text">{{ $question->ennonce }}</h6>
                                    @if(isset($question->reponse_correcte))
                                        <div class="question-answer">
                                            <i class="fas fa-check-circle text-success me-1"></i>
                                            {{ $question->reponse_correcte }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('enseignant.tests') }}" class="btn btn-outline-light-sm return-btn">
            <i class="fas fa-arrow-left me-2 "></i>Retour à la liste
        </a>
    </div>
</div>

<style>
.main-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 0 40px rgba(0,0,0,0.03);
}

.custom-header {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    border-radius: 15px 15px 0 0;
    padding: 1.5rem;
    border: none;
}

.header-title small {
    display: block;
    margin-top: 0.25rem;
}

.custom-back-btn:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(-3px);
}

.custom-body {
    padding: 2rem;
}

.info-panel {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.03);
    overflow: hidden;
}

.panel-header {
    padding: 1rem;
    background: #f8f9fa;
    border-bottom: 1px solid #edf2f9;
    display: flex;
    align-items: center;
}

.panel-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #344767;
}

.panel-content {
    padding: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
}

.info-label {
    color: #718096;
    font-size: 0.875rem;
}

.info-value {
    font-weight: 600;
    color: #2d3748;
}

.level-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 50rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.level-badge.facile { background: #def7ec; color: #0e9f6e; }
.level-badge.moyen { background: #fef3c7; color: #d97706; }
.level-badge.difficile { background: #fee2e2; color: #dc2626; }

.questions-panel {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.03);
    margin-top: 2rem;
}

.questions-count {
    background: #e8eeff;
    color: #4e73df;
    padding: 0.25rem 0.75rem;
    border-radius: 50rem;
    font-size: 0.75rem;
    font-weight: 600;
    margin-left: 0.75rem;
}

.questions-list {
    padding: 1rem;
}

.question-item {
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.question-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.question-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.question-number {
    font-weight: 600;
    color: #4e73df;
}

.question-points {
    background: #e8eeff;
    color: #4e73df;
    padding: 0.25rem 0.75rem;
    border-radius: 50rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.question-content {
    padding: 1rem;
}

.question-text {
    margin-bottom: 0.5rem;
    color: #2d3748;
}

.question-answer {
    font-size: 0.875rem;
    color: #718096;
}

.custom-alert {
    background: #f8f9fa;
    border: none;
    border-radius: 8px;
    color: #718096;
}
.return-btn {
    padding: 0.5rem 1.25rem;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.3s ease;
    background: white;
    border: 1px solidrgb(92, 92, 92);
    color: #4e73df;
}

.return-btn:hover {
    transform: translateX(-3px);
    background: #4e73df;
    color: white;
    box-shadow: 0 4px 12px rgba(78, 115, 223, 0.15);
}
</style>
@endsection
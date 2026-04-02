@extends('etudiant.layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('etudiant.tests') }}" class="btn-return">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h5 class="mb-0">{{ $test->nom_test }}</h5>
                        <div style="width: 24px"></div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="text-center mb-4">
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>
                            Test passé le {{ \Carbon\Carbon::parse($date_test)->format('d/m/Y à H:i') }}
                        </small>
                    </div>

                    <div class="score-container text-center mb-4">
                        <div class="score-circle {{ $score >= 12 ? 'success' : 'danger' }}">
                            <div class="score-number">{{ $score }}</div>
                            <div class="score-label">/20</div>
                        </div>
                        <div class="score-status mt-3">
                            <span class="status-badge {{ $score >= 12 ? 'success' : 'danger' }}">
                                {{ $score >= 12 ? 'Test réussi' : 'Test non réussi' }}
                            </span>
                        </div>
                    </div>

                    <div class="test-info card bg-light border-0">
                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas {{ $score >= 12 ? 'fa-trophy text-warning' : 'fa-target text-primary' }}"></i>
                                    </div>
                                    <div class="info-label">Performance</div>
                                    <div class="info-value">
                                        @if($score >= 16)
                                            <span class="text-success">Excellence</span>
                                            <div class="info-message">Félicitations pour votre performance exceptionnelle !</div>
                                        @elseif($score >= 12)
                                            <span class="text-primary">Réussite</span>
                                            <div class="info-message">Bien joué ! Continuez sur cette voie.</div>
                                        @else
                                            <span class="text-danger">En progression</span>
                                            <div class="info-message">Ne baissez pas les bras, persévérez !</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="info-label">Conseil</div>
                                    <div class="info-value">
                                        @if($score >= 16)
                                            <span>Excellent niveau</span>
                                            <div class="info-message">Maintenez ce niveau d'excellence !</div>
                                        @elseif($score >= 12)
                                            <span>Bon travail</span>
                                            <div class="info-message">Visez maintenant l'excellence !</div>
                                        @else
                                            <span>À renforcer</span>
                                            <div class="info-message">Revoyez les points clés du cours</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.test-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #6c757d;
}

.score-container {
    padding: 1.5rem 0;
}

.score-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: white;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    position: relative;
    transition: transform 0.3s ease;
}

.score-circle:hover {
    transform: scale(1.05);
}

.score-circle.success {
    border: 3px solid #28a745;
}

.score-circle.danger {
    border: 3px solid #dc3545;
}

.score-number {
    font-size: 2.5rem;
    font-weight: 300;
    line-height: 1;
}

.score-label {
    font-size: 1rem;
    color: #6c757d;
}

.status-badge {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
}

.status-badge.success {
    background: #d4edda;
    color: #155724;
}

.status-badge.danger {
    background: #f8d7da;
    color: #721c24;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.info-item {
    text-align: center;
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.info-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.info-icon {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #4a5568;
}

.info-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    color: #2d3748;
    font-size: 1.1rem;
    font-weight: 500;
}

.info-message {
    font-size: 0.875rem;
    color: #718096;
    margin-top: 0.5rem;
}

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

.card-header {
    padding: 0.75rem 1rem;
}

@media (max-width: 768px) {
    .container {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    .card-header h5 {
        font-size: 1rem;
    }

    .score-circle {
        width: 100px;
        height: 100px;
    }
    
    .score-number {
        font-size: 2rem;
    }
    
    .info-grid {
        gap: 1rem;
    }
    
    .info-item {
        padding: 1rem;
    }
}
</style>
@endsection
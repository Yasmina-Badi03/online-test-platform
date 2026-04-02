@extends('enseignant.layout')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4" style="color: #555;">Bienvenue, {{ auth()->user()->Nom }} !</h1>
    <p class="text-center text-muted">Suivez les performances des étudiants et gérez vos tests efficacement.</p>

    <!-- Statistiques par module -->
    <div class="row mt-5">
        @foreach ($statistiques as $stat)
            <div class="col-md-6 mb-4">
                <div class="module-card shadow-sm">
                    <div class="module-header">
                        <h3 class="module-title">
                            {{ $stat['nom_module'] }} 
                            <span class="text-muted" style="font-size: 14px;">({{ $stat['nom_classe'] }})</span>
                        </h3>
                    </div>
                    <div class="module-body">
                        <div class="stat-item">
                            <span class="stat-label">Tests Créés</span>
                            <span class="stat-value">{{ $stat['testsCrees'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Tests Passés</span>
                            <span class="stat-value">{{ $stat['testsPasses'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Pourcentage de Réussite</span>
                            <span class="stat-value">{{ $stat['pourcentageReussite'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Style général */
body {
    background-color: #f9fafb;
    font-family: 'Poppins', sans-serif;
}

/* Conteneur principal */
.container {
    max-width: 1200px;
}

/* Style des cartes de module */
.module-card {
    background-color: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e6e6e6;
}

.module-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* En-tête du module */
.module-header {
    background-color:rgb(221, 212, 212); /* Bleu clair */
    color: #555; /* Gris doux */
    padding: 15px;
    text-align: center;
    border-radius: 10px 10px 0 0;
}

.module-title {
    font-size: 18px;
   
    
    margin: 0;
}

/* Corps du module */
.module-body {
    padding: 20px;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f1f1f1;
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-label {
    font-size: 14px;
    color: #888; /* Gris clair */
}

.stat-value {
    font-size: 16px;
    font-weight: bold;
    color: #555; /* Gris doux */
}

/* Couleurs des cartes */
.module-header {
    background-color:rgb(227, 229, 230); /* Bleu clair */
}

.module-card:hover {
    border-color:rgb(207, 227, 244); /* Bleu clair au survol */
    box-shadow: 0 8px 15px rgba(144, 202, 249, 0.2);
}
</style>
@endsection
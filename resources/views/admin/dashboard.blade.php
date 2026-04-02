
@extends('admin.layout')

@section('content')
<div class="container py-5">
    <!-- Section de bienvenue -->
    <div class="text-center mb-5">
        <h1 class="display-6 fw-bold text-secondary">Bienvenue, Administrateur</h1>
        <p class="text-muted">Gérez les étudiants, enseignants, filières et modules depuis ce tableau de bord.</p>
    </div>

    <!-- Section des statistiques -->
    <div class="row g-4">
        <!-- Étudiants Inscrits -->
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-center hover-effect" style="background-color: #E3F2FD; border-radius: 12px;">
                <div class="card-body">
                    <i class="bi bi-people-fill text-primary mb-4" style="font-size: 1.8rem;"></i> <!-- Taille réduite -->
                    <h6 class="card-title text-secondary">Étudiants Inscrits</h6>
                    <p class="h4 fw-bold text-primary">{{ $totalStudents }}</p>
                </div>
            </div>
        </div>

        <!-- Enseignants Actifs -->
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-center hover-effect" style="background-color: #E8F5E9; border-radius: 12px;">
                <div class="card-body">
                    <i class="bi bi-person-badge-fill text-success mb-4" style="font-size: 1.8rem;"></i> <!-- Taille réduite -->
                    <h6 class="card-title text-secondary">Enseignants Actifs</h6>
                    <p class="h4 fw-bold text-success">{{ $totalTeachers }}</p>
                </div>
            </div>
        </div>

        <!-- Filières Disponibles -->
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-center hover-effect" style="background-color: #FFFDE7; border-radius: 12px;">
                <div class="card-body">
                    <i class="bi bi-diagram-3-fill text-warning mb-4" style="font-size: 1.8rem;"></i> <!-- Taille réduite -->
                    <h6 class="card-title text-secondary">Filières Disponibles</h6>
                    <p class="h4 fw-bold text-warning">{{ $totalDepartments }}</p>
                </div>
            </div>
        </div>

        <!-- Modules Créés -->
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 text-center hover-effect" style="background-color: #FFEBEE; border-radius: 12px;">
                <div class="card-body">
                    <i class="bi bi-journal-bookmark-fill text-danger mb-4" style="font-size: 1.8rem;"></i> <!-- Taille réduite -->
                    <h6 class="card-title text-secondary">Modules Créés</h6>
                    <p class="h4 fw-bold text-danger">{{ $totalModules }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for hover effect -->
<style>
    .hover-effect {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-effect:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
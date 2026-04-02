@extends('enseignant.layout')
@section('content')

<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <!-- En-tête de la carte -->
        <div class="card-header bg-secondary text-white text-center">
            <h3 class="mb-0">
                <i class="fas fa-info-circle"></i> Détails de la Question
            </h3>
        </div>
        <br>
        <!-- Corps de la carte -->
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-secondary">
                    <i class="fas fa-quote-left"></i>  Énoncé :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{$question->ennonce }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-success">
                    <i class="fas fa-check-circle"></i>  Réponse correcte :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{ $question->reponse_correcte }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-primary">
                    <i class="fas fa-list-ul"></i>  Choix 1 :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{$question->choix1 }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-primary">
                    <i class="fas fa-list-ul"></i>  Choix 2 :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{$question->choix2}}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-primary">
                    <i class="fas fa-list-ul"></i>  Choix 3 :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{ $question->choix3 }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-warning">
                    <i class="fas fa-star"></i>  Note :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{ $question->note }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-info">
                    <i class="fas fa-level-up-alt"></i>  Niveau :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{ ucfirst($question->niveau) }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 font-weight-bold text-danger">
                    <i class="fas fa-clock"></i>  Durée maximale :
                </div>
                <div class="col-md-8 border-bottom pb-2">{{ $question->duree_max }} secondes</div>
            </div>
        </div>

        <!-- Pied de la carte -->
        <div class="card-footer text-end bg-light">
            <a href="{{ route('enseignant.questions') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i>  Retour à la liste
            </a>
        </div>
    </div>
</div>

@endsection
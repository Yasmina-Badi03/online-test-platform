{{-- filepath: c:\wamp64\www\pfaa\resources\views\etudiant\tests.blade.php --}}
@extends('etudiant.layout')

@section('content')
<div class="container mt-5">
    <!-- Titre stylisé avec Bootstrap -->
    <h1 class="text-center mb-4 text-secondary">Tests Disponibles</h1><br>

    <!-- Style inline pour uniformiser les boutons -->
    <style>
        .btn-status {
            font-size: 14px; /* Taille de police uniforme */
            font-weight: bold; /* Texte en gras */
            border-radius: 5px; /* Coins arrondis */
            padding: 5px 10px; /* Espacement interne */
            text-transform: uppercase; /* Texte en majuscules */
            width: 120px; /* Largeur uniforme */
            height: 40px; /* Hauteur uniforme */
            display: flex; /* Utilisation de flexbox */
            align-items: center; /* Centrer verticalement */
            justify-content: center; /* Centrer horizontalement */
        }

        .btn-passer {
            background-color: #d4edda; /* Vert clair */
            color: #00b300; /* Texte vert électrique */
            border: 1px solid #c3e6cb; /* Bordure verte */
        }

        .btn-consulter {
            background-color: #cce5ff; /* Bleu clair */
            color: #0056ff; /* Texte bleu électrique */
            border: 1px solid #b8daff; /* Bordure bleue */
        }

        .btn-expire {
            background-color: #f8d7da; /* Rouge clair */
            color: #ff0000; /* Texte rouge électrique */
            border: 1px solid #f5c6cb; /* Bordure rouge */
        }

        .btn-programme {
            background-color: #e2e3e5; /* Gris clair */
            color: #808080; /* Texte gris électrique */
            border: 1px solid #d6d8db; /* Bordure grise */
        }
    </style>

    @if($tests->isEmpty())
        <p class="text-center text-muted">Aucun test disponible pour le moment.</p>
    @else
        <!-- Tableau stylisé avec Bootstrap -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Nom du Test</th>
                        <th>Module</th>
                        <th>Date de Lancement</th>
                        <th>Date d'Expiration</th>
                        <th>Niveau</th>
                        <th class="text-center">Actions</th> <!-- Centrer l'en-tête -->
                    </tr>
                </thead>
                <tbody>
                    @foreach($tests as $test)
                    <tr>
                        <td>{{ $test->nom_test }}</td>
                        <td>{{ $test->nom_module }}</td>
                        <td>{{ $test->date_lancement }}</td>
                        <td>{{ $test->date_expiration }}</td>
                        <td>{{ ucfirst($test->niveau) }}</td>
                        <td class="text-center"> <!-- Centrer les boutons -->
                            <div class="d-flex justify-content-center">
                                @php
                                    $today = now()->setTimezone('Africa/Casablanca');
                                    $dateLancement = \Carbon\Carbon::parse($test->date_lancement);
                                    $dateExpiration = \Carbon\Carbon::parse($test->date_expiration);
                                @endphp

                                @if($test->score !== null)
                                    <a href="{{ route('etudiant.test.result', ['id_test' => $test->id]) }}" 
                                       class="btn-status btn-consulter">Consulter</a>
                                @elseif($today->gt($dateExpiration))
                                    <button class="btn-status btn-expire" disabled>Expiré</button>
                                @elseif($today->lt($dateLancement))
                                    <button class="btn-status btn-programme" disabled>Programmé</button>
                                @else
                                    <a href="{{ route('etudiant.test.showQuestion', ['id_test' => $test->id, 'index' => 0]) }}" 
                                       class="btn-status btn-passer">Passer</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@extends('enseignant.layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Modifier le test</h5>
                    <span class="badge bg-primary">{{ $test->nom_module }}</span>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('enseignant.test.update', $test->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nom_test" class="form-label">Nom du test</label>
                            <input type="text" class="form-control" id="nom_test" name="nom_test" 
                                value="{{ old('nom_test', $test->nom_test) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="debut" class="form-label">Date de début</label>
                            <input type="datetime-local" class="form-control" id="debut" name="debut" 
                                value="{{ date('Y-m-d\TH:i', strtotime($test->date_lancement)) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="fin" class="form-label">Date de fin</label>
                            <input type="datetime-local" class="form-control" id="fin" name="fin" 
                                value="{{ date('Y-m-d\TH:i', strtotime($test->date_expiration)) }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('enseignant.tests') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
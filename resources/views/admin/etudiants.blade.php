
@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <!-- Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Barre d'outils -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <!-- Groupe de gauche (Filière, Classe, Exporter) -->
        <div class="d-flex align-items-center flex-wrap gap-3">
            <!-- Sélection de la filière -->
            <div class="d-flex align-items-center gap-2">
                <label for="filiere" class="mb-0 fw-bold">Filière</label>
                <select id="filiere" class="form-select form-select-sm">
                    <option value="">-- Sélectionnez une filière --</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->nom_filiere }}">{{ $filiere->nom_filiere }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sélection de la classe -->
            <div class="d-flex align-items-center gap-2">
                <label for="classe" class="mb-0 fw-bold">Classe</label>
                <select id="classe" class="form-select form-select-sm">
                    <option value="">-- Sélectionnez d'abord une filière --</option>
                </select>
            </div>

            <!-- Bouton Filtrer -->
            <button id="btn-filtrer" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-filter"></i> Filtrer
            </button>

            <!-- Bouton Exporter -->
            <a href="{{ route('admin.etudiants.export') }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-download"></i> Exporter
            </a>
        </div>

        <!-- Bouton Ajouter Étudiant aligné à droite -->
        <a href="{{ route('admin.ajouterEtudiant.formulaire') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Ajouter Étudiant
        </a>
    </div>
    <!-- Tableau des étudiants -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Groupe</th>
                    <th class="text-center"> Action</th>
                </tr>
            </thead>
            <tbody id="etudiants-table">
                @foreach($etudiants as $etudiant)
                <tr>
                    <td class="text-center">{{ $etudiant->id }}</td>
                    <td>{{ $etudiant->nom }}</td>
                    <td>{{ $etudiant->prenom }}</td>
                    <td>{{ $etudiant->email }}</td>
                    <td>{{ $etudiant->telephone }}</td>
                    <td>{{ $etudiant->groupe }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    const csrfToken = "{{ csrf_token() }}";
</script>

<!-- Script pour gérer la sélection de la filière et de la classe -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Charger les classes dynamiquement en fonction de la filière sélectionnée
        $('#filiere').change(function () {
            const filiere = $(this).val();

            // Réinitialiser le menu déroulant des classes
            $('#classe').html('<option value="">-- Sélectionnez une classe --</option>');

            if (filiere) {
                $.ajax({
                    url: "{{ route('admin.classes.parFiliere') }}",
                    method: "GET",
                    data: { filiere: filiere },
                    success: function (data) {
                        data.forEach(classe => {
                            $('#classe').append(`<option value="${classe.nom_classe}">${classe.nom_classe}</option>`);
                        });
                    },
                    error: function (xhr) {
                        console.error('Erreur lors du chargement des classes :', xhr.responseText);
                    }
                });
            }
        });

        // Filtrer les étudiants
        $('#btn-filtrer').click(function () {
            const filiere = $('#filiere').val();
            const classe = $('#classe').val();

            $.ajax({
                url: "{{ route('admin.etudiants.filtrer') }}",
                method: "GET",
                data: { filiere: filiere, classe: classe },
                success: function (data) {
                    let lignes = '';
                    if (data.length === 0) {
                        lignes = `<tr><td colspan="7" class="text-center">Aucun étudiant trouvé</td></tr>`;
                    } else {
                        data.forEach(etudiant => {
                            lignes += `
                                <tr>
                                    <td>${etudiant.id}</td>
                                    <td>${etudiant.Nom}</td>
                                    <td>${etudiant.Prenom}</td>
                                    <td>${etudiant.email}</td>
                                    <td>${etudiant.telephone}</td>
                                    <td>${etudiant.groupe}</td>
                                    <td class="text-center">
                                        <a href="/admin/etudiants/${etudiant.id}/edit" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="/admin/etudiants/${etudiant.id}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });
                    }
                    $('#etudiants-table').html(lignes);
                },
                error: function (xhr) {
                    console.error('Erreur lors du filtrage :', xhr.responseText);
                    $('#etudiants-table').html(`<tr><td colspan="7" class="text-center">Erreur lors du filtrage</td></tr>`);
                }
            });
        });
    });
</script>

<script>
    // Masquer les alertes après 5 secondes
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => alert.classList.add('fade'));
        setTimeout(() => alerts.forEach(alert => alert.remove()), 200); // Supprimer complètement après l'animation
    }, 5000);
</script>
@endsection
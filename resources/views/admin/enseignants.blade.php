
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
        <!-- Groupe de gauche (Département, Exporter) -->
        <div class="d-flex align-items-center flex-wrap gap-3">
            <!-- Sélection du département -->
            <div class="d-flex align-items-center gap-2">
                <label for="departement" class="mb-0 fw-bold">Département</label>
                <select id="departement" class="form-select form-select-sm">
                    <option value="">-- Sélectionnez le département --</option>
                    <option value="TRI">TRI</option>
                    <option value="STIN">STIN</option>
                </select>
            </div>

            <!-- Bouton Filtrer -->
            <button id="btn-filtrer" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-filter"></i> Filtrer
            </button>

            <!-- Bouton Exporter -->
            <a href="{{ route('admin.enseignants.export') }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-download"></i> Exporter
            </a>
        </div>

        <!-- Bouton Ajouter Enseignant aligné à droite -->
        <a href="{{ route('admin.enseignants.ajouter') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Ajouter Enseignant
        </a>
    </div>

    <!-- Tableau des enseignants -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Département</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enseignants as $enseignant)
                <tr>
                    <td class="text-center">{{ $enseignant->id }}</td>
                    <td>{{ $enseignant->nom }}</td>
                    <td>{{ $enseignant->prenom }}</td>
                    <td>{{ $enseignant->email }}</td>
                    <td>{{ $enseignant->telephone }}</td>
                    <td>{{ $enseignant->departement }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.enseignants.edit', ['id' => $enseignant->id]) }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.enseignants.destroy', ['id' => $enseignant->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet enseignant ?');">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#btn-filtrer').click(function () {
            const departement = $('#departement').val(); // Récupère la valeur du champ "departement"

            $.ajax({
                url: "{{ route('admin.enseignants.filtrer') }}", // Utilise la route définie
                method: "GET",
                data: { departement: departement }, // Envoie le département sélectionné
                success: function (data) {
                    let lignes = '';
                    if (data.length === 0) {
                        lignes = `<tr><td colspan="7" class="text-center">Aucun enseignant trouvé</td></tr>`;
                    } else {
                        data.forEach(enseignant => {
                            lignes += `
                                <tr>
                                    <td>${enseignant.id}</td>
                                    <td>${enseignant.nom}</td>
                                    <td>${enseignant.prenom}</td>
                                    <td>${enseignant.email}</td>
                                    <td>${enseignant.telephone}</td>
                                    <td>${enseignant.departement}</td>
                                    <td class="text-center">
                                        <a href="/admin/enseignants/${enseignant.id}/edit" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="/admin/enseignants/${enseignant.id}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet enseignant ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });
                    }
                    $('tbody').html(lignes); // Met à jour le tableau avec les nouvelles données
                },
                error: function (xhr) {
                    console.error(xhr.responseText); // Affiche les erreurs dans la console
                    $('tbody').html(`<tr><td colspan="7" class="text-center">Erreur lors du filtrage</td></tr>`);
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
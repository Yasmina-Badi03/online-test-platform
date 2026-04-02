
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
      <div class="d-flex align-items-center flex-wrap gap-3">
        <!-- Sélection de la classe et bouton Filtrer -->
        <div class="d-flex align-items-center gap-2">
            <label for="classe" class="mb-0 fw-bold">Classe</label>
            <select id="classe" name="classe" class="form-select form-select-sm" required>
                <option value="">-- Sélectionnez une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->nom_classe }}">{{ $classe->nom_classe }}</option>
                @endforeach
            </select> 
        </div>
        <button id="btn-filtrer" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-filter"></i> Filtrer
        </button>
        </div>
        <!-- Bouton Ajouter Module -->
        <a href="{{ route('admin.modules.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Ajouter Module
        </a>
    </div>

    <!-- Tableau des modules -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Module</th>
                    <th>Filière</th>
                    <th>Classe</th>
                    <th>Enseignant</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($modules) && count($modules) > 0)
                    @foreach($modules as $module)
                    <tr>
                        <td>{{ $module->nom_module }}</td>
                        <td>{{ $module->filiere ?? '?' }}</td>
                        <td>{{ $module->nom_classe }}</td>
                        <td>{{ $module->enseignant ?? '?' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.modules.edit', $module->id_module) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.modules.destroy', $module->id_module) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ce module ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center">Aucun module trouvé</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Script pour gérer le filtrage -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        function chargerModules() {
            const classe = $('#classe').val();

            console.log('Classe sélectionnée :', classe);

            $.ajax({
                url: "{{ route('admin.modules.filtrer') }}", // Route pour filtrer les modules
                method: "GET",
                data: { classe: classe },
                success: function (data) {
                    console.log('Données reçues :', data);
                    let lignes = '';
                    if (data.length === 0) {
                        lignes = `<tr><td colspan="5" class="text-center">Aucun module trouvé</td></tr>`;
                    } else {
                        data.forEach(module => {
                            lignes += `
                                <tr>
                                    <td>${module.module}</td>
                                    <td>${module.filiere}</td>
                                    <td>${module.classe}</td>
                                    <td>${module.enseignant}</td>
                                    <td class="text-center">
                                        <a href="/admin/modules/${module.id_module}/edit" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                        <form action="/admin/modules/${module.id_module}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ce module ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });
                    }
                    $('tbody').html(lignes);
                },
                error: function (xhr, status, error) {
                    console.error('Erreur lors du filtrage :', xhr.responseText);
                    $('tbody').html(`<tr><td colspan="5" class="text-center">Erreur lors du filtrage</td></tr>`);
                }
            });
        }

        // Déclencher le filtrage lorsque le bouton "Filtrer" est cliqué
        $('#btn-filtrer').click(chargerModules);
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
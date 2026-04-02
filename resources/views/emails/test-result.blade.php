<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .result-card {
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px;
            border-radius: 8px;
        }
        .success { color: green; }
        .failure { color: red; }
    </style>
</head>
<body>
    <h2>Bonjour {{ $user->prenom }} {{ $user->nom }},</h2>
    
    <div class="result-card">
        <h3>Résultats de votre test : {{ $testName }} "{{ $moduleName }} "</h3>
        <p><strong>Score obtenu :</strong> {{ $score }}/20</p>
        <p><strong>Statut :</strong> 
            <span class="{{ $validation ? 'success' : 'failure' }}">
                {{ $validation ? 'Validé' : 'Non validé' }}
            </span>
        </p>
        <p><strong>Date du test :</strong> {{ $dateTest }}</p>
    </div>

    <p>Continuez vos efforts !</p>
    <p>Cordialement,<br>L'équipe ENSAJ</p>
</body>
</html>
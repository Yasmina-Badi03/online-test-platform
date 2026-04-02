
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue</title>
</head>
<body>
    <h1>Bienvenue sur la plateforme de tests en ligne de l'ENSAJ</h1>
    <p>Bonjour {{ $user->Prenom }} {{ $user->Nom }},</p>
    <p>Votre compte a été créé avec succès. Voici vos informations de connexion :</p>
    <ul>
        <li><strong>Email :</strong> {{ $user->email }}</li>
        <li><strong>Mot de passe :</strong> {{ $password }}</li>
    </ul>
    <p>Nous vous recommandons de changer votre mot de passe après votre première connexion.</p>
    <p>Bonne chance sur la plateforme !</p>
    <p>Cordialement,<br>L'équipe ENSAJ</p>
</body>
</html>
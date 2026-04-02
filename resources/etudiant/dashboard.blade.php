<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord Étudiant</title>
</head>
<body>
    <h1>Bienvenue Étudiant !</h1>
    <p>Vous pouvez consulter vos cours et votre emploi du temps.</p>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Se déconnecter</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>
</html>

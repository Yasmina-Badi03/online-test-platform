{{-- filepath: c:\wamp64\www\pfaa\resources\views\etudiant\layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tests</title>
    
    <link rel="icon" type="image/png" href="{{ asset('uploads/logo_ensaj.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('styles/accueiladmin.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
        <!-- Logo et nom du site -->
        <div class="logo">
            <img src="{{ asset('uploads/logo_ensaj.png') }}" alt="Logo">
            <span>Online Test</span>
        </div>

        <ul class="side-menu">
            <!-- Lien vers le Dashboard -->
            <li><a href="{{ route('etudiant.dashboard') }}"><i class='bx bxs-dashboard'></i><span>Dashboard</span></a></li>

            <!-- Lien vers Mes Tests -->
            <li><a href="{{ route('etudiant.tests') }}"><i class='bx bxs-chart'></i><span>Mes Tests</span></a></li>

            <!-- Lien pour la déconnexion -->
            <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class='bx bx-log-out-circle'></i><span>Déconnexion</span></a></li> 
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;"> 
                @csrf
            </form>
        </ul>
    </div>

    <div class="content" id="content">
        <div class="navbar">
            <button class="btn btn-light" id="toggleSidebar"><i class="bx bx-menu"></i></button>
            <div class="user-profile d-flex align-items-center">
                @auth
                    <span>Bonjour, {{ Auth::user()->Nom }} {{ Auth::user()->Prenom }}</span>
                @else
                    <span>Bonjour, Invité</span>
                @endauth
                <img src="{{ asset('uploads/image.png') }}" alt="User Profile">
            </div>
        </div>
        <br>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarLinks = document.querySelectorAll(".sidebar a");
            const currentPath = window.location.pathname;

            sidebarLinks.forEach(link => {
                // Vérifier si on est sur la page test_question ou tests
                if (link.pathname === "/etudiant/tests" && 
                    (currentPath.includes('/etudiant/test') || currentPath === "/etudiant/tests")) {
                    link.classList.add("active");
                } else if (link.pathname === currentPath) {
                    link.classList.add("active");
                }
            });
        });

        document.getElementById("toggleSidebar").addEventListener("click", () => {
            const sidebar = document.getElementById("sidebar");
            const content = document.getElementById("content");
            const overlay = document.getElementById("sidebarOverlay");

            if (window.innerWidth <= 768) {
                sidebar.classList.toggle("active");
            } else {
                sidebar.classList.toggle("collapsed");
                content.classList.toggle("collapsed");
            }

            if (sidebar.classList.contains("active")) {
                overlay.style.display = "block";
            } else {
                overlay.style.display = "none";
            }
        });

        document.getElementById("sidebarOverlay").addEventListener("click", () => {
            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("sidebarOverlay");
            sidebar.classList.remove("active");
            overlay.style.display = "none";
        });
    </script>
</body>
</html>
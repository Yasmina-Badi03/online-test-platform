<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/logo_ensaj.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('styles/accueiladmin.css') }}">
</head>
<body>
    <div id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
    <div class="logo">
            <img src="{{ asset('uploads/logo_ensaj.png') }}" alt="Logo" style="width: 60px; height: auto;">
            <span>Online Test</span>
        </div>
        <ul class="side-menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class='bx bxs-dashboard'></i><span>Dashboard</span></a></li>
            <li><a href="{{ route('admin.etudiants') }}"><i class='bx bx-user'></i><span>Gérer étudiants</span></a></li>
            <li><a href="{{ route('admin.enseignants') }}"><i class='bx bx-chalkboard'></i><span>Gérer enseignants</span></a></li>
           
            <li><a href="{{ route('admin.modules') }}"><i class='bx bx-book-alt'></i><span>Gérer modules</span></a></li>
           
            <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class='bx bx-log-out-circle'></i><span>Déconnexion</span></a></li>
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
            <span>Bonjour, {{ Auth::user()->Prenom }} {{ Auth::user()->Nom }} </span>
            @else
                <span>Bonjour, Invité</span>
            @endauth
                <img src="{{ asset('uploads/image.png') }}"alt="User Profile">
                
            </div>
        </div>
        <br>
        @yield('content')
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
                    document.addEventListener("DOMContentLoaded", function () {
            const sidebarLinks = document.querySelectorAll(".sidebar a");
            const currentPath = window.location.pathname;

            sidebarLinks.forEach(link => {
                // Comparer le chemin exact
                if (link.pathname === currentPath) {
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

            // Gestion de l'overlay
            if (sidebar.classList.contains("active")) {
                overlay.style.display = "block";
            } else {
                overlay.style.display = "none";
            }
            });

            // Fermer le sidebar au clic sur l'overlay
            document.getElementById("sidebarOverlay").addEventListener("click", () => {
            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("sidebarOverlay");
            sidebar.classList.remove("active");
            overlay.style.display = "none";
            });
    </script>
</body>
</html>
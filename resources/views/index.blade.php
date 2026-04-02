<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tests</title>
    <link rel="icon" type="image/png" href="uploads/website_icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/accueil.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-sticky" style="background-color: #e3f2fd;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="uploads/website_icon.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-center">
                Tests
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Nos services</a>
                    </li>
                </ul>
                <div class="search-box">
                    <input type="text" placeholder="Rechercher...">
                    <i class="bi bi-search search-icon"></i>
                </div>
                <div class="rightNavBar">
                    <button id="redirectButton" class="btn btn-outline-primary d-flex align-items-center shape">Se connecter</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section d'accueil -->
    <div class="container my-5">
        <div class="row align-items-center">
            <!-- Colonne pour la description -->
            <div class="col-md-6">
                <h2>Bienvenue sur Online Tests</h2>
                <p id="dynamicText" class="text-secondary"></p>
                <a href="#" class="btn btn-primary">Commencer maintenant</a>
            </div>
            <!-- Colonne pour l'image -->
             <div class="col-md-6 text-center">
                <img src="uploads/HomeImg.jpeg" alt="Image d'accueil" class="img-fluid rounded image-hidden" id="homeImage">
            </div>
        </div>
    </div>

    <!-- Section Nos Services -->
    <div id="services" class="container-fluid espaces">
        <div class="row justify-content-center">
            <!-- Bloc pour les enseignants -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card p-4 rounded shadow-sm hover-scale">
                    <h2>Enseignants</h2>
                    <p class="text-secondary">
                        Tout ce dont vous avez besoin pour créer et réaliser des tests en ligne. Nous simplifions tous les éléments afin que vous puissiez administrer vos tests en toute confiance, sans complexité technique.
                    </p>
                </div>
            </div>
            <!-- Bloc pour les étudiants -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card p-4 rounded shadow-sm hover-scale">
                    <h2>Étudiants</h2>
                    <p class="text-secondary">
                        Dans cet espace, vous pouvez passer vos examens en ligne. Ces tests sont conçus pour mesurer vos connaissances et suivre votre progression. Préparez-vous bien et donnez le meilleur de vous-même!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Colonne 1 : À propos -->
                <div class="col-md-4">
                    <h5>À propos</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.html">Qui sommes-nous ?</a></li>
                        <li><a href="team.html">Notre équipe</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                <!-- Colonne 2 : Services -->
                <div class="col-md-4">
                    <h5>Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="services.html">Nos services</a></li>
                        <li><a href="pricing.html">Tarifs</a></li>
                        <li><a href="faq.html">FAQ</a></li>
                    </ul>
                </div>
                <!-- Colonne 3 : Légal -->
                <div class="col-md-4">
                    <h5>Légal</h5>
                    <ul class="list-unstyled">
                        <li><a href="terms.html">Conditions d'utilisation</a></li>
                        <li><a href="privacy.html">Politique de confidentialité</a></li>
                        <li><a href="cookies.html">Gestion des cookies</a></li>
                    </ul>
                </div>
            </div>
            <!-- Copyright -->
            <div class="text-center mt-4">
                <p>&copy; Online Tests SYY.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('redirectButton').addEventListener('click', function() {
            window.location.href = "{{ route('login') }}";
        });
    </script>
 <script>
    window.onload = function () {
        // Effet d'écriture pour le paragraphe
        const text = "Testez vos connaissances, identifiez vos points faibles et progressez rapidement grâce à nos analyses détaillées et nos conseils pratiques.";
        const dynamicTextElement = document.getElementById("dynamicText");
        let index = 0;

        function typeEffect() {
            if (index < text.length) {
                dynamicTextElement.textContent += text.charAt(index);
                index++;
                setTimeout(typeEffect, 50); // Ajustez la vitesse (50ms par lettre)
            }
        }
        typeEffect();

        // Effet d'apparition pour l'image principale
        const homeImage = document.getElementById("homeImage");
        setTimeout(() => {
            homeImage.classList.remove("image-hidden");
            homeImage.classList.add("image-visible");
        }, 800); // Délai de 800ms avant l'apparition
    };
</script>
</body>
</html> 
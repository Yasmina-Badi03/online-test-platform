<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tests</title>
    <link rel="icon" type="png" href="uploads/website_icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
    
</head>
<body>
    <!-- Conteneur principal -->
    <div class="container-fluid h-100 d-flex align-items-center justify-content-center">
        <div class="card login-card">
            <div class="card-body">
           
                <div class="avatar">
                    <img src="uploads/new_icon.jpg" alt="User Avatar">
                </div>

                <!-- Formulaire de connexion -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Mot de passe" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Se souvenir de moi</label>
                        </div>
                        <a href="#" class="forgot-password">mot de passe oublié?</a>
                    </div>
                    <button type="submit" class="btn w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
        
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    });
    </script>
   <style>
.input-group .btn-outline-secondary {
    border: none;
    background: transparent;
    color: #6c757d;
    padding: 0 12px;
}

.input-group .btn-outline-secondary:hover {
    background: transparent;
    color: #4a4a4a;
}

.input-group .btn-outline-secondary:focus {
    box-shadow: none;
    background: transparent;
}
</style>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/Auth/styleLogin.css">
</head>
<body>

        <div class="ici">
            <div class="left-section">
                <div class="logo-container">
                    <div class="logo">
                        <img src="images/imag.png" alt="Logo">
                    </div>
                </div>
            </div>
            
            <div class="right-section">
                    @if($errors->any())
                    <p class="error">{{ $errors->first() }}</p>
                    @endif
                <form class="login-form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <h2>Connexion</h2>

                    <div class="form-group" >
                        <label for="MT">Matricule</label>
                        <input type="text" id="email" placeholder="Matricule" name="matricule" required>
                    </div>
                    
                    <div class="form-group" style="position:relative;">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" placeholder="Entrez votre mot de passe" name="password" required>
                        <span class="show-password" onclick="togglePassword()" title="Afficher/Masquer le mot de passe">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#3498db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;top:32px;right:28px;cursor:pointer;">
                                <path d="M1 11C1 11 5 4 12 4s11 7 11 7-5 7-11 7S1 11 1 11z"/>
                                <circle cx="12" cy="11" r="3"/>
                            </svg>
                        </span>
                    </div>
                     <a class="link" href="{{ route('register.form') }}">Créer un compte</a>
                    <button type="submit" class="login-btn">Se connecter</button>
                </form>
                
            </div>
        </div>
  
  
<script>
    function togglePassword() {
        var input = document.getElementById("password");
        var icon = document.getElementById("eyeIcon");

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = '<path d="M1 11C1 11 5 4 12 4s11 7 11 7-5 7-11 7S1 11 1 11z"/><circle cx="12" cy="11" r="3"/><line x1="4" y1="4" x2="20" y2="20" stroke="#21c451" stroke-width="2"/>';
        } else {
            input.type = "password";
            icon.innerHTML = '<path d="M1 11C1 11 5 4 12 4s11 7 11 7-5 7-11 7S1 11 1 11z"/><circle cx="12" cy="11" r="3"/>';
        }
    }
</script>

</body>
</html>

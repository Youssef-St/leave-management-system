<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/Auth/styleCree.css">
    <title>Document</title>
</head>
<body>
    
        <div class="ici">
            <div class="left-section">
                <div class="logo-container">
                    <div class="logo"><img src="images/imag.png" alt="Logo"></div>
                </div>
            </div>
            
            <div class="right-section">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form class="login-form" action="{{ route('register') }}" method="POST">
                    @csrf
                    <h2>Créer un compte Chef</h2>

                    <div class="form-group" >
                        <label for="MT">Matricule</label>
                        <input type="text" id="email"  name="matricule" required>
                        @error('matricule') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name" >Nom</label>
                        <input type="text" name="name"  required>
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name" >Prenom</label>
                        <input type="text" name="prenom" required>
                        @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="email" >Adresse Email</label>
                        <input type="email" name="email" required>
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" >Mot de passe</label>
                        <input type="password" name="password" required>
                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation"  required>
                    </div>
                    <button type="submit" class="Cree-btn">Créer</button>
                </form>
                
            </div>
        </div>
  
  

</html>
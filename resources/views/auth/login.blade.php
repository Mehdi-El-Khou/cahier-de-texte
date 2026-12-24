<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
</head>
<body>
    <div class="container">
        <header>Cahier de Texte - Connexion</header>
        <main>
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Adresse Email :</label>
                    <input type="email" name="email" id="email" placeholder="Entrez votre email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de Passe :</label>
                    <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe" required>
                </div>
                <button type="submit">Connexion</button>
            </form>
            
            <p>Vous n'avez pas de compte ? <a href="{{ route('signup') }}">S'inscrire</a></p>
        </main>
        
    </div>
</body>
</html>

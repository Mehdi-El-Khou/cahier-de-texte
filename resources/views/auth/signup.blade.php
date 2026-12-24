<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <header>Cahier de Texte - Inscription</header>
        <main>
            <form action="{{ route('signup') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nom Complet :</label>
                    <input type="text" name="name" id="name" placeholder="Entrez votre nom complet" required>
                </div>
                <div class="form-group">
                    <label for="email">Adresse Email :</label>
                    <input type="email" name="email" id="email" placeholder="Entrez votre email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de Passe :</label>
                    <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmez le Mot de Passe :</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirmez votre mot de passe" required>
                </div>
                <!-- Champ caché pour définir le rôle par défaut -->
                <input type="hidden" name="role" value="prof">
                <button type="submit">S'inscrire</button>
                </form>
            
            <p>Si vous avez déja compte ? <a href="{{ route('login') }}">Se connecter</a></p>
        </main>
            </form>
        </main>
    </div>
</body>
</html>

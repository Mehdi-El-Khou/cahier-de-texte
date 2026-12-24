<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Rapport</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-left">
            <h2>Cahier de Texte</h2>
        </div>
        <div class="nav-right">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Déconnecter</button>
            </form>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <header>
            <h1>Modifier le contenu pour la classe {{ $report->classe->name }}</h1>
        </header>

        <main>
            <!-- Formulaire pour modifier le rapport et le cahier de texte -->
            <form action="{{ route('prof.updateReport', $report->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="content">Rapport</label>
                    <textarea name="content" id="content" rows="5" required>{{ $report->content }}</textarea>
                </div>

                <div class="form-group">
                    <label for="cahier_de_text">Cahier de Texte</label>
                    <textarea name="cahier_de_text" id="cahier_de_text" rows="5" required>{{ $report->cahier_de_text }}</textarea>
                </div>

               

                <button type="submit">Mettre à jour</button>
            </form>
        </main>
    </div>
</body>
</html>

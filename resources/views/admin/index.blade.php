<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Professeurs</title>
    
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
            <h1>Gestion des Professeurs</h1>
        </header>

        <main>
            <h2>Liste des Professeurs</h2>
            @if(session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profs as $prof)
                        <tr>
                            <td>{{ $prof->name }}</td>
                            <td>{{ $prof->email }}</td>
                            <td>
                                <!-- Formulaire de suppression -->
                                <form action="{{ route('admin.destroy', $prof->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Supprimer</button>
                                </form>

                                <!-- Formulaire de mise à jour -->
                                <form action="{{ route('admin.update', $prof->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $prof->name }}" required>
                                    <input type="email" name="email" value="{{ $prof->email }}" required>
                                    <button type="submit">Mettre à jour</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="form-container">
                <h2>Ajouter un Professeur</h2>
                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nom :</label>
                        <input type="text" id="name" name="name" placeholder="Entrez le nom du professeur" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email :</label>
                        <input type="email" id="email" name="email" placeholder="Entrez l'email du professeur" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input type="password" id="password" name="password" placeholder="Entrez un mot de passe" required>
                    </div>
                    <button type="submit">Ajouter</button>
                </form>
            </div>
            <div class="schedule-container">
    <h2>Emplois du Temps des Professeurs</h2>
    @foreach ($profs as $prof)
        <h3>Emploi du temps de {{ $prof->name }}</h3>
        @php
            $profSchedules = $schedules->where('user_id', $prof->id);
        @endphp
        @if($profSchedules->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Heure</th>
                        <th>Classe</th>
                        <th>Matière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profSchedules as $schedule)
                        <tr>
                            <td>{{ $schedule->day }}</td>
                            <td>{{ $schedule->time }}</td>
                            <td>{{ $schedule->classe->name ?? 'Non défini' }}</td>
                            <td>{{ $schedule->subject }}</td>
                            <td>
                            <form action="{{ route('admin.updateSchedule', $schedule->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="day" value="{{ $schedule->day }}" required>
    <input type="time" name="time" value="{{ $schedule->time }}" required>
    <input type="text" name="subject" value="{{ $schedule->subject }}" required>
    <button type="submit">Mettre à jour</button>
</form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Aucun emploi du temps disponible pour {{ $prof->name }}.</p>
        @endif
    @endforeach
</div>

 
        </main>
    </div>
</body>
</html>

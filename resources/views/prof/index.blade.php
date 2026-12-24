<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Professeur</title>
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
            <h1>Bienvenue, {{ $user->name }}</h1>
        </header>

        <main>
            <!-- Navigation -->
            <nav class="button-group">
                <button id="btn-schedule" onclick="showSection('schedule')">Emploi du Temps</button>
                <button id="btn-classes" onclick="showSection('classes')">Classes</button>
                <button id="btn-reports" onclick="showSection('reports')">Rapports/Cahier de Texte</button>
            </nav>

            <!-- Section: Emploi du Temps -->
            <section id="schedule" class="content-section">
                <h2>Emploi du Temps</h2>
                @if($schedules->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th>Jour</th>
                                <th>Heure</th>
                                <th>Classe</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->day }}</td>
                                <td>{{ $schedule->time }}</td>
                                <td>{{ $schedule->classe->name ?? 'Non défini' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>Aucun emploi du temps disponible.</p>
                @endif
            </section>

            <!-- Section: Classes -->
            <section id="classes" class="content-section" style="display: none;">
                <h2>Classes</h2>
                @if($classes->isNotEmpty())
                    <ul>
                        @foreach($classes as $classe)
                        <li>{{ $classe->name }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>Aucune classe disponible.</p>
                @endif
            </section>

            <!-- Section: Rapports et Cahier de Texte -->
            <section id="reports" class="content-section" style="display: none;">
                <h2>Rapports et Cahiers de Texte</h2>
                @if($reports->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th>Classe</th>
                                <th>Rapport</th>
                                <th>Cahier de Texte</th>
                                
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                            <tr>
                                <td>{{ $report->classe->name ?? 'Non défini' }}</td>
                                <td>{{ $report->content }}</td>
                                <td>{{ $report->cahier_de_text }}</td>
                                
                                <td>
                                    <a href="{{ route('prof.editReport', ['reportId' => $report->id]) }}" class="button-modify">Modifier</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>Aucun rapport ou cahier de texte disponible.</p>
                @endif
            </section>
        </main>
    </div>

    <script>
        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(section => {
                section.style.display = 'none';
            });
            document.getElementById(sectionId).style.display = 'block';
        }
    </script>
</body>
</html>

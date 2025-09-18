<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Emploi du Temps - Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-900">Mon Emploi du Temps</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</span>
                    <a href="{{ route('etudiants.dashboard') }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i>Retour au dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <form method="GET" action="{{ route('etudiants.emploi-du-temps') }}">
                <div class="flex flex-wrap items-center gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Semaine</label>
                        <input type="week" name="semaine" value="{{ $startDate->format('Y-\WW') }}" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition-colors">
                            <i class="fas fa-filter mr-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Emploi du temps -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Emploi du Temps de la Semaine</h2>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('etudiants.emploi-du-temps', ['semaine' => $startDate->copy()->subWeek()->format('Y-m-d')]) }}" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <span class="text-sm font-medium text-gray-700">
                        Semaine du {{ $startDate->format('d') }} - {{ $endDate->format('d M Y') }}
                    </span>
                    <a href="{{ route('etudiants.emploi-du-temps', ['semaine' => $startDate->copy()->addWeek()->format('Y-m-d')]) }}" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="w-20 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lundi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mardi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mercredi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jeudi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendredi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Samedi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($creneauxHoraires as $creneau => $heures)
                        <tr>
                            <td class="px-4 py-8 text-sm font-medium text-gray-900 bg-gray-50">
                                {{ $heures['debut'] }}
                                <br>
                                <span class="text-xs text-gray-500">{{ $heures['fin'] }}</span>
                            </td>
                            @for($i = 0; $i < 6; $i++)
                            <td class="px-4 py-8 text-sm border-l border-gray-200">
                                @php
                                    $seance = $emploiOrganise[$creneau][$i] ?? null;
                                    $couleurs = [
                                        'cours_en_presentiel' => ['bg' => 'bg-blue-100', 'border' => 'border-blue-500', 'text' => 'text-blue-900', 'text-sm' => 'text-blue-700', 'text-xs' => 'text-blue-600', 'badge' => 'bg-blue-200'],
                                        'e-learning' => ['bg' => 'bg-purple-100', 'border' => 'border-purple-500', 'text' => 'text-purple-900', 'text-sm' => 'text-purple-700', 'text-xs' => 'text-purple-600', 'badge' => 'bg-purple-200'],
                                        'workshop' => ['bg' => 'bg-green-100', 'border' => 'border-green-500', 'text' => 'text-green-900', 'text-sm' => 'text-green-700', 'text-xs' => 'text-green-600', 'badge' => 'bg-green-200'],
                                    ];
                                    $couleur = $couleurs[$seance->type ?? 'cours_en_presentiel'] ?? $couleurs['cours_en_presentiel'];
                                @endphp
                                @if($seance)
                                    <div class="{{ $couleur['bg'] }} border-l-4 {{ $couleur['border'] }} p-3 rounded-r-lg">
                                        <div class="font-medium {{ $couleur['text'] }}">{{ $seance->module->nom ?? 'Module' }}</div>
                                        <div class="text-xs {{ $couleur['text-sm'] }} mt-1">
                                            {{ $seance->professeur->user->prenom ?? '' }} {{ $seance->professeur->user->nom ?? '' }}
                                        </div>
                                        <div class="text-xs {{ $couleur['text-xs'] }}">{{ $seance->salle ?? 'Salle non définie' }}</div>
                                        <div class="text-xs {{ $couleur['text-xs'] }} mt-1">
                                            <span class="{{ $couleur['badge'] }} px-2 py-1 rounded">
                                                @switch($seance->type)
                                                    @case('cours_en_presentiel')
                                                        Présentiel
                                                        @break
                                                    @case('e-learning')
                                                        E-learning
                                                        @break
                                                    @case('workshop')
                                                        Workshop
                                                        @break
                                                    @default
                                                        Présentiel
                                                @endswitch
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Légende -->
        <div class="mt-6 bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Légende des Types de Cours</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-200 rounded mr-3"></div>
                    <span class="text-sm text-gray-700"><strong>Présentiel :</strong> Cours en salle de classe</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-purple-200 rounded mr-3"></div>
                    <span class="text-sm text-gray-700"><strong>E-learning :</strong> Cours en ligne</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-200 rounded mr-3"></div>
                    <span class="text-sm text-gray-700"><strong>Workshop :</strong> Travaux pratiques</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
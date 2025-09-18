<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Professeur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary': {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>

</head>
<body class="bg-gray-50 font-sans">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-primary-500 rounded-xl flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Dashboard Professeur</h1>
                            <p class="text-gray-600">Bienvenue, Prof. {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Matricule</p>
                            <p class="font-semibold text-gray-900">{{ Auth::user()->matricule ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Département</p>
                            <p class="font-semibold text-gray-900">{{ Auth::user()->professeur->departement ?? 'Informatique' }}</p>
                        </div>
                        <div class="relative">
                            <button class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 transition-colors">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h6v-2H4v2z"></path>
                                </svg>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Classes Enseignées -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Classes Enseignées</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $classesEnseignees }}</p>
                            <p class="text-xs text-green-600">Classes actives</p>
                        </div>
                    </div>
                </div>

                <!-- Étudiants Total -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Étudiants Total</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalEtudiants }}</p>
                            <p class="text-xs text-blue-600">Toutes classes</p>
                        </div>
                    </div>
                </div>

                <!-- Cours Cette Semaine -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Cours Cette Semaine</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalSeancesSemaine }}</p>
                            <p class="text-xs text-purple-600">{{ $seancesTerminees }} terminées</p>
                        </div>
                    </div>
                </div>

                <!-- Taux de Présence Moyen -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Taux de Présence</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $tauxPresence }}%</p>
                            <p class="text-xs text-green-600">Moyenne générale</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Emploi du Temps Aujourd'hui -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h2 class="text-xl font-semibold text-gray-900">Mes Cours Aujourd'hui</h2>
                            <span class="text-sm text-gray-500">{{ date('l, d F Y') }}</span>
                        </div>
                        <div class="p-6">
                            @if($seancesAujourdhui->count() > 0)
                                <div class="space-y-4">
                                    @foreach($seancesAujourdhui as $index => $seance)
                                        @php
                                            $colors = [
                                                ['from' => 'blue-50', 'to' => 'blue-100', 'border' => 'blue-200', 'bg' => 'blue-500', 'text' => 'blue-600'],
                                                ['from' => 'green-50', 'to' => 'green-100', 'border' => 'green-200', 'bg' => 'green-500', 'text' => 'green-600'],
                                                ['from' => 'purple-50', 'to' => 'purple-100', 'border' => 'purple-200', 'bg' => 'purple-500', 'text' => 'purple-600'],
                                                ['from' => 'orange-50', 'to' => 'orange-100', 'border' => 'orange-200', 'bg' => 'orange-500', 'text' => 'orange-600']
                                            ];
                                            $color = $colors[$index % 4];
                                            
                                            $now = now();
                                            $seanceStart = null;
                                            $seanceEnd = null;
                                            
                                            if ($seance->date && $seance->heure_debut) {
                                                try {
                                                    $seanceStart = \Carbon\Carbon::parse($seance->date->format('Y-m-d') . ' ' . $seance->heure_debut->format('H:i:s'));
                                                } catch (Exception $e) {
                                                    $seanceStart = null;
                                                }
                                            }
                                            
                                            if ($seance->date && $seance->heure_fin) {
                                                try {
                                                    $seanceEnd = \Carbon\Carbon::parse($seance->date->format('Y-m-d') . ' ' . $seance->heure_fin->format('H:i:s'));
                                                } catch (Exception $e) {
                                                    $seanceEnd = null;
                                                }
                                            }
                                            
                                            if ($seanceStart && $seanceEnd && $now->between($seanceStart, $seanceEnd)) {
                                                $statut = 'En cours';
                                                $statutClass = 'bg-green-100 text-green-800';
                                            } elseif ($seanceStart && $now->lt($seanceStart)) {
                                                $statut = 'À venir';
                                                $statutClass = 'bg-blue-100 text-blue-800';
                                            } elseif ($seanceEnd && $now->gt($seanceEnd)) {
                                                $statut = 'Terminé';
                                                $statutClass = 'bg-gray-100 text-gray-800';
                                            } else {
                                                $statut = 'Programmé';
                                                $statutClass = 'bg-yellow-100 text-yellow-800';
                                            }
                                        @endphp
                                        
                                        <div class="flex items-center p-4 bg-gradient-to-r from-{{ $color['from'] }} to-{{ $color['to'] }} rounded-xl border border-{{ $color['border'] }}">
                                            <div class="flex-shrink-0">
                                                <div class="w-14 h-14 bg-{{ $color['bg'] }} rounded-xl flex items-center justify-center">
                                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h3 class="text-lg font-semibold text-gray-900">{{ $seance->module->nom ?? 'Module' }}</h3>
                                                        <p class="text-sm text-gray-600">Classe: {{ $seance->classe->nom ?? 'N/A' }}</p>
                                                        <p class="text-xs text-gray-500 flex items-center mt-1">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            </svg>
                                                            {{ $seance->salle ?? 'Salle non définie' }}
                                                        </p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-lg font-bold text-{{ $color['text'] }}">{{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}</p>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statutClass }}">
                                                            {{ $statut }}
                                                        </span>
                                                        <p class="text-xs text-gray-500 mt-1">{{ $seance->classe->etudiants->count() ?? 0 }} étudiants</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun cours aujourd'hui</h3>
                                    <p class="mt-1 text-sm text-gray-500">Vous n'avez pas de cours programmés pour aujourd'hui.</p>
                                </div>
                            @endif

                            <!-- Actions rapides -->
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="flex flex-wrap gap-3">
                                    <button class="flex items-center px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Marquer les présences
                                    </button>
                                    <button class="flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                                        </svg>
                                        Voir planning complet
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Séances de Demain -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-6">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h2 class="text-xl font-semibold text-gray-900">Mes Cours Demain</h2>
                            <span class="text-sm text-gray-500">{{ \Carbon\Carbon::tomorrow()->format('l, d F Y') }}</span>
                        </div>
                        <div class="p-6">
                            @if($seancesDemain->count() > 0)
                                <div class="space-y-4">
                                    @foreach($seancesDemain as $index => $seance)
                                        @php
                                            $colors = [
                                                ['from' => 'indigo-50', 'to' => 'indigo-100', 'border' => 'indigo-200', 'bg' => 'indigo-500', 'text' => 'indigo-600'],
                                                ['from' => 'pink-50', 'to' => 'pink-100', 'border' => 'pink-200', 'bg' => 'pink-500', 'text' => 'pink-600'],
                                                ['from' => 'teal-50', 'to' => 'teal-100', 'border' => 'teal-200', 'bg' => 'teal-500', 'text' => 'teal-600'],
                                                ['from' => 'yellow-50', 'to' => 'yellow-100', 'border' => 'yellow-200', 'bg' => 'yellow-500', 'text' => 'yellow-600']
                                            ];
                                            $color = $colors[$index % 4];
                                        @endphp
                                        
                                        <div class="bg-gradient-to-r from-{{ $color['from'] }} to-{{ $color['to'] }} border border-{{ $color['border'] }} rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-3 h-3 bg-{{ $color['bg'] }} rounded-full"></div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-900">{{ $seance->module->nom ?? 'Module non défini' }}</h4>
                                                        <p class="text-sm text-gray-600">{{ $seance->classe->nom ?? 'Classe non définie' }}</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-medium text-{{ $color['text'] }}">
                                                        {{ $seance->heure_debut ? $seance->heure_debut->format('H:i') : 'Heure non définie' }} - 
                                                        {{ $seance->heure_fin ? $seance->heure_fin->format('H:i') : 'Heure non définie' }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">{{ $seance->salle ?? 'Salle non définie' }}</p>
                                                </div>
                                            </div>
                                            <div class="mt-2 flex items-center justify-between">
                                                <span class="text-xs text-gray-500">
                                                    {{ $seance->classe->etudiants->count() ?? 0 }} étudiants
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun cours demain</h3>
                                    <p class="mt-1 text-sm text-gray-500">Vous n'avez pas de cours programmés pour demain.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Navigation par Dates -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-xl font-semibold text-gray-900">Voir les séances d'autres jours</h2>
                        </div>
                        <div class="p-6">
                            <form method="GET" action="{{ route('professeur.dashboard') }}" class="space-y-4">
                                <div>
                                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Sélectionner une date</label>
                                    <input type="date" 
                                           id="date" 
                                           name="date" 
                                           value="{{ $dateSelectionnee }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                </div>
                                <button type="submit" 
                                        class="w-full bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600 transition-colors">
                                    Voir les séances
                                </button>
                            </form>

                            @if(request('date') && $seancesDateSelectionnee)
                                <div class="mt-6 pt-6 border-t border-gray-100">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                        Séances du {{ \Carbon\Carbon::parse($dateSelectionnee)->format('l, d F Y') }}
                                    </h3>
                                    @if($seancesDateSelectionnee->count() > 0)
                                        <div class="space-y-3">
                                            @foreach($seancesDateSelectionnee as $seance)
                                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <h4 class="font-medium text-gray-900">{{ $seance->module->nom ?? 'Module non défini' }}</h4>
                                                            <p class="text-sm text-gray-600">{{ $seance->classe->nom ?? 'Classe non définie' }}</p>
                                                        </div>
                                                        <div class="text-right">
                                                            <p class="text-sm font-medium text-gray-700">
                                                                {{ $seance->heure_debut ? $seance->heure_debut->format('H:i') : 'Heure non définie' }} - 
                                                                {{ $seance->heure_fin ? $seance->heure_fin->format('H:i') : 'Heure non définie' }}
                                                            </p>
                                                            <p class="text-xs text-gray-500">{{ $seance->salle ?? 'Salle non définie' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <p class="text-sm text-gray-500">Aucune séance programmée pour cette date.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Statistiques Rapides -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Statistiques Rapides</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Taux de présence</span>
                                <span class="text-sm font-semibold text-green-600">{{ $tauxPresence }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $tauxPresence }}%"></div>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Cours cette semaine</span>
                                <span class="text-sm font-semibold text-blue-600">{{ $totalSeancesSemaine }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Cours terminés</span>
                                <span class="text-sm font-semibold text-green-600">{{ $seancesTerminees }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Classes Enseignées -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Mes Classes</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            @php
                                $classesUniques = $professeur->seances()
                                    ->with(['classe.etudiants', 'module'])
                                    ->get()
                                    ->groupBy('classe_id')
                                    ->map(function($seances) {
                                        $seance = $seances->first();
                                        return [
                                            'classe' => $seance->classe,
                                            'modules' => $seances->pluck('module')->unique('id')
                                        ];
                                    });
                                $colors = ['blue', 'green', 'purple', 'orange', 'indigo', 'pink'];
                            @endphp
                            
                            @forelse($classesUniques as $index => $data)
                                @php
                                    $color = $colors[$index % count($colors)];
                                @endphp
                                <div class="flex items-center justify-between p-3 bg-{{ $color }}-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $data['classe']->nom ?? 'Classe' }}</p>
                                        <p class="text-xs text-gray-500">{{ $data['classe']->etudiants->count() ?? 0 }} étudiants</p>
                                    </div>
                                    <span class="text-xs bg-{{ $color }}-100 text-{{ $color }}-800 px-2 py-1 rounded-full">
                                        {{ $data['modules']->first()->nom ?? 'Module' }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <p class="text-sm text-gray-500">Aucune classe assignée</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Actions Rapides -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Actions Rapides</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="{{ route('professeur.seances') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                                    </svg>
                                </div>
                                Mes séances
                            </a>
                            
                            <a href="{{ route('professeur.seances') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                </div>
                                Saisir les présences
                            </a>
                            
                            <a href="{{ route('professeur.statistiques') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                Voir les statistiques
                            </a>
                            
                            <a href="#" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-orange-200 transition-colors">
                                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                Mon profil
                            </a>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Nouveau cours ajouté</p>
                                    <p class="text-xs text-gray-500">Laravel avancé - Vendredi 14h</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3 p-3 bg-yellow-50 rounded-lg">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Absence non justifiée</p>
                                    <p class="text-xs text-gray-500">Jean Dupont - Cours JavaScript</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Présences validées</p>
                                    <p class="text-xs text-gray-500">Cours Laravel - 25/25 étudiants</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Animation des cartes au survol
        document.querySelectorAll('.hover\\:shadow-md').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'all 0.2s ease-in-out';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Mise à jour de l'heure en temps réel
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            });
            
            // Mettre à jour les heures affichées si nécessaire
            console.log('Heure actuelle:', timeString);
        }

        // Mettre à jour toutes les minutes
        setInterval(updateTime, 60000);
        updateTime(); // Appel initial
    </script>
</body>
</html>



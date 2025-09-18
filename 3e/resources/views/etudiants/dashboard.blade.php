<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Étudiant</title>
</head>
<script src="https://cdn.tailwindcss.com"></script>
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<style>
    *{
        font-family: 'Poppins', sans-serif;
    }
</style>
<body>
    <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Étudiant</h1>
                    <p class="text-gray-600 mt-1">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Matricule</p>
                        <p class="font-semibold text-gray-900">{{ Auth::user()->etudiant->matricule ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Classe</p>
                        <p class="font-semibold text-gray-900">{{ Auth::user()->etudiant->classe->nom ?? 'N/A' }}</p>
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
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Taux de Présence -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Taux de Présence</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $tauxPresence }}%</p>
                    </div>
                </div>
            </div>

            <!-- Note d'Assiduité -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Note d'Assiduité</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $noteAssiduite }}/20</p>
                    </div>
                </div>
            </div>

            <!-- Absences -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Absences ce mois</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $absencesCeMois }}</p>
                    </div>
                </div>
            </div>

            <!-- Retards -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Retards ce mois</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $retardsCeMois }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Emploi du Temps Aujourd'hui -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Emploi du Temps - {{ date('d/m/Y') }}</h2>
                    </div>
                    <div class="p-6">
                        @if($seancesAujourdhui->count() > 0)
                            <div class="space-y-4">
                                @foreach($seancesAujourdhui as $seance)
                                    @php
                                        $presence = $seance->presences->first();
                                        $statutPresence = $presence ? $presence->statut : null;
                                        
                                        // Déterminer la couleur et le statut d'affichage
                                        $couleurFond = 'bg-gray-50';
                                        $couleurBordure = 'border-gray-200';
                                        $couleurIcone = 'bg-gray-100';
                                        $couleurTexte = 'text-gray-600';
                                        $statutTexte = 'Non marqué';
                                        $couleurStatut = 'bg-gray-100 text-gray-800';
                                        
                                        if ($statutPresence === 'present') {
                                            $couleurFond = 'bg-green-50';
                                            $couleurBordure = 'border-green-200';
                                            $couleurIcone = 'bg-green-100';
                                            $couleurTexte = 'text-green-600';
                                            $statutTexte = 'Présent';
                                            $couleurStatut = 'bg-green-100 text-green-800';
                                        } elseif ($statutPresence === 'absent') {
                                            $couleurFond = 'bg-red-50';
                                            $couleurBordure = 'border-red-200';
                                            $couleurIcone = 'bg-red-100';
                                            $couleurTexte = 'text-red-600';
                                            $statutTexte = 'Absent';
                                            $couleurStatut = 'bg-red-100 text-red-800';
                                        } elseif ($statutPresence === 'retard') {
                                            $couleurFond = 'bg-yellow-50';
                                            $couleurBordure = 'border-yellow-200';
                                            $couleurIcone = 'bg-yellow-100';
                                            $couleurTexte = 'text-yellow-600';
                                            $statutTexte = 'Retard';
                                            $couleurStatut = 'bg-yellow-100 text-yellow-800';
                                        }
                                    @endphp
                                    
                                    <div class="flex items-center p-4 {{ $couleurFond }} rounded-lg border {{ $couleurBordure }}">
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 {{ $couleurIcone }} rounded-lg flex items-center justify-center">
                                                <svg class="w-6 h-6 {{ $couleurTexte }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h3 class="text-sm font-semibold text-gray-900">{{ $seance->module->nom ?? 'Module non défini' }}</h3>
                                                    <p class="text-sm text-gray-600">Prof. {{ $seance->professeur->user->prenom ?? '' }} {{ $seance->professeur->user->nom ?? 'Professeur non défini' }}</p>
                                                    <p class="text-xs text-gray-500">{{ $seance->salle ?? 'Salle non définie' }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-medium {{ $couleurTexte }}">
                                                        {{ $seance->heure_debut ? $seance->heure_debut->format('H:i') : 'Heure non définie' }} - 
                                                        {{ $seance->heure_fin ? $seance->heure_fin->format('H:i') : 'Heure non définie' }}
                                                    </p>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $couleurStatut }}">
                                                        {{ $statutTexte }}
                                                    </span>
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
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Graphique de Présence -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Présence cette semaine</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Lundi</span>
                                <div class="flex space-x-1">
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Mardi</span>
                                <div class="flex space-x-1">
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Mercredi</span>
                                <div class="flex space-x-1">
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Jeudi</span>
                                <div class="flex space-x-1">
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Vendredi</span>
                                <div class="flex space-x-1">
                                    <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between text-xs text-gray-500">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                                    Présent
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-yellow-400 rounded-full mr-1"></div>
                                    Retard
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-red-400 rounded-full mr-1"></div>
                                    Absent
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-blue-400 rounded-full mr-1"></div>
                                    À venir
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Rapides -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Actions Rapides</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('etudiants.emploi-du-temps') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a4 4 0 11-8 0v-4m4-4h8m-4-4v8m-4 4h8"></path>
                            </svg>
                            Voir l'emploi du temps complet
                        </a>
                        <a href="{{ route('etudiants.absences') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Historique des présences
                        </a>
                        <a href="{{ route('etudiants.absences') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2zM4 7h12V5H4v2z"></path>
                            </svg>
                            Justifier une absence
                        </a>
                        <a href="{{ route('etudiants.assiduite') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Mon assiduité
                        </a>
                        <a href="#" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Mon profil
                        </a>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-red-400 rounded-full mt-2"></div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-900">Absence non justifiée</p>
                                    <p class="text-xs text-gray-500">Cours de Mathématiques - 12/09</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-yellow-400 rounded-full mt-2"></div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-900">Retard signalé</p>
                                    <p class="text-xs text-gray-500">Cours de Physique - 11/09</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-blue-400 rounded-full mt-2"></div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-900">Changement d'horaire</p>
                                    <p class="text-xs text-gray-500">Cours d'Histoire - 15/09</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Actualisation automatique des données toutes les 5 minutes
    setInterval(function() {
        // Ici on pourrait ajouter du code AJAX pour actualiser les données
        console.log('Actualisation des données...');
    }, 300000);
</script>
</body>
</html>



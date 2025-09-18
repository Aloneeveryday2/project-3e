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
</head>
<body>
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Statistiques de Présence</h1>
                    <p class="text-sm text-gray-600">Visualisation des taux de présence de vos classes</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('professeur.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Séances</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSeances }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Séances avec Présences</p>
                        <p class="text-2xl font-semibold text-green-600">{{ $seancesAvecPresences }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-percentage text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Taux de Saisie</p>
                        <p class="text-2xl font-semibold text-purple-600">
                            {{ $totalSeances > 0 ? round(($seancesAvecPresences / $totalSeances) * 100) : 0 }}%
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques par classe -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Statistiques par Classe</h2>
            </div>
            
            @if($statistiquesClasses->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($statistiquesClasses as $stats)
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ $stats['classe']->nom ?? 'Classe' }}</h3>
                                    <p class="text-sm text-gray-500">{{ $stats['classe']->etudiants->count() ?? 0 }} étudiants inscrits</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-blue-600">{{ $stats['taux_presence'] }}%</div>
                                    <div class="text-sm text-gray-500">Taux de présence</div>
                                </div>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div class="mb-4">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Taux de présence global</span>
                                    <span>{{ $stats['taux_presence'] }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-300" 
                                         style="width: {{ $stats['taux_presence'] }}%"></div>
                                </div>
                            </div>
                            
                            <!-- Détails des présences -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-green-50 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-green-800">Présents</p>
                                            <p class="text-2xl font-bold text-green-600">{{ $stats['total_presences'] }}</p>
                                        </div>
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-yellow-50 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-yellow-800">Retards</p>
                                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['total_retards'] }}</p>
                                        </div>
                                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-red-50 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-red-800">Absents</p>
                                            <p class="text-2xl font-bold text-red-600">{{ $stats['total_absences'] }}</p>
                                        </div>
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-times text-red-600"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('professeur.seances') }}?classe={{ $stats['classe']->id }}" 
                                       class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                        <i class="fas fa-list mr-2"></i>
                                        Voir les séances
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-bar text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune statistique disponible</h3>
                    <p class="text-gray-500">Vous devez d'abord saisir des présences pour voir les statistiques.</p>
                    <div class="mt-6">
                        <a href="{{ route('professeur.seances') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-plus mr-2"></i>
                            Saisir des présences
                        </a>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Graphique de tendance (placeholder pour future implémentation) -->
        <div class="mt-8 bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution des Présences</h3>
            <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-chart-line text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500">Graphique d'évolution des présences</p>
                    <p class="text-sm text-gray-400">Fonctionnalité à venir</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
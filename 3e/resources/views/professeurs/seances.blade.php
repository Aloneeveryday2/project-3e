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
                    <h1 class="text-2xl font-bold text-gray-900">Mes Séances</h1>
                    <p class="text-sm text-gray-600">Consultation et gestion de vos séances programmées</p>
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
        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-64">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filtrer par période</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="all">Toutes les séances</option>
                        <option value="today">Aujourd'hui</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                    </select>
                </div>
                <div class="flex-1 min-w-64">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filtrer par statut</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="all">Tous les statuts</option>
                        <option value="programmee">Programmée</option>
                        <option value="en_cours">En cours</option>
                        <option value="terminee">Terminée</option>
                        <option value="annulee">Annulée</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Liste des séances -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Liste des séances ({{ $seances->total() }})</h2>
            </div>
            
            @if($seances->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($seances as $seance)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-4">
                                        <!-- Statut -->
                                        <div class="flex-shrink-0">
                                            @php
                                                $statusColors = [
                                                    'programmee' => 'bg-blue-100 text-blue-800',
                                                    'en_cours' => 'bg-green-100 text-green-800',
                                                    'terminee' => 'bg-gray-100 text-gray-800',
                                                    'annulee' => 'bg-red-100 text-red-800'
                                                ];
                                                $statusLabels = [
                                                    'programmee' => 'Programmée',
                                                    'en_cours' => 'En cours',
                                                    'terminee' => 'Terminée',
                                                    'annulee' => 'Annulée'
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$seance->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusLabels[$seance->statut] ?? ucfirst($seance->statut) }}
                                            </span>
                                        </div>
                                        
                                        <!-- Informations principales -->
                                        <div class="flex-1">
                                            <h3 class="text-lg font-medium text-gray-900">{{ $seance->module->nom ?? 'Module' }}</h3>
                                            <div class="mt-1 flex items-center space-x-6 text-sm text-gray-500">
                                                <div class="flex items-center">
                                                    <i class="fas fa-users mr-1"></i>
                                                    <span>{{ $seance->classe->nom ?? 'Classe' }}</span>
                                                </div>
                                                <div class="flex items-center">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                                    <span>{{ $seance->salle ?? 'Salle non définie' }}</span>
                                                </div>
                                                <div class="flex items-center">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    <span>{{ $seance->date ? $seance->date->format('d/m/Y') : 'Date non définie' }}</span>
                                                </div>
                                                <div class="flex items-center">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <span>{{ $seance->heure_debut ? $seance->heure_debut->format('H:i') : 'Heure non définie' }} - {{ $seance->heure_fin ? $seance->heure_fin->format('H:i') : 'Heure non définie' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex items-center space-x-3">
                                    @php
                                        $dateLimit = now()->subWeeks(2);
                                        $modificationPossible = $seance->date >= $dateLimit;
                                    @endphp
                                    
                                    @if($seance->statut !== 'annulee')
                                        <a href="{{ route('professeur.seances.presences', $seance) }}" 
                                           class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            Gérer les présences
                                        </a>
                                    @endif
                                    
                                    @if(!$modificationPossible)
                                        <span class="inline-flex items-center px-3 py-2 text-sm text-gray-500 bg-gray-100 rounded-md">
                                            <i class="fas fa-lock mr-2"></i>
                                            Verrouillée
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Informations supplémentaires -->
                            @if($seance->presences->count() > 0)
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-6 text-sm">
                                        @php
                                            $totalEtudiants = $seance->presences->count();
                                            $presents = $seance->presences->where('statut', 'present')->count();
                                            $retards = $seance->presences->where('statut', 'retard')->count();
                                            $absents = $seance->presences->where('statut', 'absent')->count();
                                            $tauxPresence = $totalEtudiants > 0 ? round((($presents + $retards) / $totalEtudiants) * 100) : 0;
                                        @endphp
                                        
                                        <div class="flex items-center text-green-600">
                                            <i class="fas fa-check mr-1"></i>
                                            <span>{{ $presents }} présents</span>
                                        </div>
                                        <div class="flex items-center text-yellow-600">
                                            <i class="fas fa-clock mr-1"></i>
                                            <span>{{ $retards }} retards</span>
                                        </div>
                                        <div class="flex items-center text-red-600">
                                            <i class="fas fa-times mr-1"></i>
                                            <span>{{ $absents }} absents</span>
                                        </div>
                                        <div class="flex items-center text-blue-600">
                                            <i class="fas fa-chart-line mr-1"></i>
                                            <span>{{ $tauxPresence }}% de présence</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <p class="text-sm text-gray-500 italic">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Aucune présence enregistrée pour cette séance
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $seances->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-calendar-times text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune séance trouvée</h3>
                    <p class="text-gray-500">Vous n'avez aucune séance programmée pour le moment.</p>
                </div>
            @endif
        </div>
    </div>
</div>
</body>
</html>
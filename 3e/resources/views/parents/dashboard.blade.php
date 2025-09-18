<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Parent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Parent</h1>
                    <p class="text-gray-600 mt-1">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Enfant suivi</p>
                        @if(isset($etudiants) && $etudiants->count() > 0)
                            <p class="font-semibold text-gray-900">{{ $etudiants->first()['etudiant']->user->prenom }} {{ $etudiants->first()['etudiant']->user->nom }}</p>
                        @else
                            <p class="font-semibold text-gray-900">Non défini</p>
                        @endif
                    </div>
                    <div class="relative">
                        <button class="flex items-center text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Sélection de l'enfant (si plusieurs enfants) -->
        @if(isset($etudiants) && $etudiants->count() > 1)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Suivi de scolarité</h2>
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700">Enfant :</label>
                    <select id="enfantSelect" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($etudiants as $index => $etudiantData)
                            <option value="{{ $index }}" {{ $index == 0 ? 'selected' : '' }}>
                                {{ $etudiantData['etudiant']->user->prenom }} {{ $etudiantData['etudiant']->user->nom }} - {{ $etudiantData['etudiant']->classe->nom ?? 'Classe non assignée' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        @elseif(isset($etudiants) && $etudiants->count() == 1)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Suivi de scolarité</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">
                        Enfant : {{ $etudiants->first()['etudiant']->user->prenom }} {{ $etudiants->first()['etudiant']->user->nom }} - {{ $etudiants->first()['etudiant']->classe->nom ?? 'Classe non assignée' }}
                    </span>
                </div>
            </div>
        </div>
        @endif

        <!-- Statistiques de présence -->
        @if(isset($etudiants) && $etudiants->count() > 0)
            @php $premierEtudiant = $etudiants->first(); @endphp
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" id="statistiques">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Taux de Présence</p>
                            <p class="text-2xl font-bold text-gray-900" id="tauxPresence">{{ $premierEtudiant['taux_presence'] }}%</p>
                            <p class="text-xs text-green-600">30 derniers jours</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100">
                            <i class="fas fa-times text-red-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Absences</p>
                            <p class="text-2xl font-bold text-gray-900" id="totalAbsences">{{ $premierEtudiant['total_absences'] }}</p>
                            <p class="text-xs text-red-600" id="absencesNonJustifiees">{{ $premierEtudiant['absences_non_justifiees'] }} non justifiées</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Retards</p>
                            <p class="text-2xl font-bold text-gray-900" id="retards">{{ $premierEtudiant['retards'] }}</p>
                            <p class="text-xs text-yellow-600">Ce mois</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100">
                            <i class="fas fa-graduation-cap text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Note d'Assiduité</p>
                            <p class="text-2xl font-bold text-gray-900" id="noteAssiduite">{{ $premierEtudiant['note_assiduite']['note'] }}</p>
                            <p class="text-xs text-blue-600" id="valeurAssiduite">{{ $premierEtudiant['note_assiduite']['valeur'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                <div class="text-center py-8">
                    <i class="fas fa-user-graduate text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun étudiant associé</h3>
                    <p class="text-gray-600">Aucun étudiant n'est actuellement associé à votre compte parent.</p>
                </div>
            </div>
        @endif

        <!-- Graphiques et informations détaillées -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Évolution de la présence -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution de la Présence</h3>
                <canvas id="presenceChart" width="400" height="200"></canvas>
            </div>
            
            <!-- Répartition par type de cours -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Présence par Type de Cours</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between" data-type="presentiel">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-blue-500 rounded mr-3"></div>
                            <span class="text-sm font-medium text-gray-700">Présentiel</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: 87%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-900">87%</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between" data-type="elearning">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-purple-500 rounded mr-3"></div>
                            <span class="text-sm font-medium text-gray-700">E-learning</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: 82%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-900">82%</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between" data-type="workshop">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                            <span class="text-sm font-medium text-gray-700">Workshop</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 89%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-900">89%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides et absences récentes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Actions rapides -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
                <div class="space-y-3">
                    <a href="{{ route('parents.absences') }}" class="flex items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                        <i class="fas fa-calendar-times text-red-600 mr-4 text-xl"></i>
                        <div>
                            <h3 class="font-semibold text-red-900">Consulter les absences</h3>
                            <p class="text-sm text-red-700">Voir l'historique des absences</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('parents.emploi-du-temps') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <i class="fas fa-calendar-alt text-blue-600 mr-4 text-xl"></i>
                        <div>
                            <h3 class="font-semibold text-blue-900">Emploi du temps</h3>
                            <p class="text-sm text-blue-700">Voir le planning de la semaine</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('parents.assiduite') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <i class="fas fa-chart-line text-green-600 mr-4 text-xl"></i>
                        <div>
                            <h3 class="font-semibold text-green-900">Rapport d'assiduité</h3>
                            <p class="text-sm text-green-700">Consulter les statistiques</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                        <i class="fas fa-envelope text-yellow-600 mr-3"></i>
                        <span class="text-yellow-900 font-medium">Contacter l'établissement</span>
                    </a>
                </div>
            </div>
            
            <!-- Absences récentes -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Absences Récentes</h3>
                <div class="space-y-3" id="absencesRecentes">
                    @if(isset($etudiants) && $etudiants->count() > 0 && isset($premierEtudiant['absences_recentes']) && $premierEtudiant['absences_recentes']->count() > 0)
                        @foreach($premierEtudiant['absences_recentes'] as $absence)
                            @php
                                $couleur = match($absence->statut) {
                                    'justifiee' => 'green',
                                    'non_justifiee' => 'red',
                                    default => 'yellow'
                                };
                                $texteStatut = match($absence->statut) {
                                    'justifiee' => 'Justifiée',
                                    'non_justifiee' => 'Non justifiée',
                                    default => 'En attente'
                                };
                            @endphp
                            <div class="flex items-center justify-between p-3 bg-{{ $couleur }}-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-{{ $couleur }}-900">
                                        {{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }} - {{ $absence->cours->nom ?? 'Cours non spécifié' }}
                                    </p>
                                    <p class="text-xs text-{{ $couleur }}-700">
                                        {{ \Carbon\Carbon::parse($absence->heure_debut)->format('H:i') }} - {{ \Carbon\Carbon::parse($absence->heure_fin)->format('H:i') }} ({{ $absence->type ?? 'Présentiel' }})
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $couleur }}-100 text-{{ $couleur }}-800">
                                    {{ $texteStatut }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-6">
                            <i class="fas fa-check-circle text-green-400 text-3xl mb-2"></i>
                            <p class="text-gray-600">Aucune absence récente</p>
                            <p class="text-sm text-gray-500">Votre enfant a une excellente assiduité !</p>
                        </div>
                    @endif
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('parents.absences') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Voir toutes les absences →
                    </a>
                </div>
            </div>
        </div>

        <!-- Notifications importantes -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-medium text-yellow-900 mb-2">Notifications Importantes</h3>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li>• Votre enfant a 5 absences non justifiées ce mois</li>
                        <li>• Changement d'horaire pour le cours de Physique du 20/01/2024</li>
                        <li>• Réunion parents-professeurs prévue le 25/01/2024</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Données des étudiants pour JavaScript
        const etudiantsData = @json($etudiants);
        
        // Fonction pour mettre à jour les statistiques
        function updateStatistiques(index) {
            if (etudiantsData && etudiantsData[index]) {
                const etudiant = etudiantsData[index];
                
                // Mettre à jour les statistiques
                document.getElementById('tauxPresence').textContent = etudiant.taux_presence + '%';
                document.getElementById('totalAbsences').textContent = etudiant.total_absences;
                document.getElementById('absencesNonJustifiees').textContent = etudiant.absences_non_justifiees + ' non justifiées';
                document.getElementById('retards').textContent = etudiant.retards;
                document.getElementById('noteAssiduite').textContent = etudiant.note_assiduite.note;
                document.getElementById('valeurAssiduite').textContent = etudiant.note_assiduite.valeur;
                
                // Mettre à jour les graphiques de présence par type de cours
                updatePresenceParTypeCours(etudiant);
            }
        }
        
        // Fonction pour mettre à jour les présences par type de cours
        function updatePresenceParTypeCours(etudiant) {
            // Données par défaut ou calculées selon l'étudiant
            const presenceData = etudiant.presence_par_type || {
                presentiel: 87,
                elearning: 82,
                workshop: 89
            };
            
            // Mettre à jour les barres de progression
            const presentielBar = document.querySelector('[data-type="presentiel"] .bg-blue-500');
            const elearningBar = document.querySelector('[data-type="elearning"] .bg-purple-500');
            const workshopBar = document.querySelector('[data-type="workshop"] .bg-green-500');
            
            const presentielText = document.querySelector('[data-type="presentiel"] .text-gray-900');
            const elearningText = document.querySelector('[data-type="elearning"] .text-gray-900');
            const workshopText = document.querySelector('[data-type="workshop"] .text-gray-900');
            
            if (presentielBar && presentielText) {
                presentielBar.style.width = presenceData.presentiel + '%';
                presentielText.textContent = presenceData.presentiel + '%';
            }
            
            if (elearningBar && elearningText) {
                elearningBar.style.width = presenceData.elearning + '%';
                elearningText.textContent = presenceData.elearning + '%';
            }
            
            if (workshopBar && workshopText) {
                workshopBar.style.width = presenceData.workshop + '%';
                workshopText.textContent = presenceData.workshop + '%';
            }
        }
        
        // Gestionnaire d'événement pour le sélecteur d'enfant
        const enfantSelect = document.getElementById('enfantSelect');
        if (enfantSelect) {
            enfantSelect.addEventListener('change', function() {
                const selectedIndex = parseInt(this.value);
                updateStatistiques(selectedIndex);
            });
        }

        // Graphique d'évolution de la présence
        const ctx = document.getElementById('presenceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sept', 'Oct', 'Nov', 'Déc', 'Jan'],
                datasets: [{
                    label: 'Taux de présence (%)',
                    data: [88, 85, 82, 84, 85.2],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 70,
                        max: 100
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Actualisation automatique des données toutes les 5 minutes
        setInterval(function() {
            // Ici, vous pouvez ajouter du code pour actualiser les données via AJAX
            console.log('Actualisation des données...');
        }, 300000); // 5 minutes
    </script>
</body>
</html>
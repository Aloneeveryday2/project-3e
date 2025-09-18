<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport d'assiduité de l'enfant - Parent</title>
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
                    <h1 class="text-3xl font-bold text-gray-900">Rapport d'Assiduité</h1>
                    <p class="text-gray-600 mt-1">Suivi de l'assiduité de {{ $enfant->prenom ?? 'votre enfant' }} {{ $enfant->nom ?? '' }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('parent.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Sélection de l'enfant et note globale -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700">Enfant :</label>
                    <select id="enfantSelect" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Marie Dupont - 3ème A</option>
                        <option value="2">Axel Tejy - 3ème B</option>
                    </select>
                </div>
                
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full text-white">
                        <div class="text-center">
                            <div class="text-2xl font-bold">B+</div>
                            <div class="text-xs opacity-90">16.5/20</div>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-700 mt-2">Note d'Assiduité Globale</p>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i class="fas fa-percentage text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Taux de Présence</p>
                        <p class="text-2xl font-bold text-gray-900">85.2%</p>
                        <p class="text-xs text-green-600">+2.1% vs mois dernier</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Jours Présents</p>
                        <p class="text-2xl font-bold text-gray-900">142</p>
                        <p class="text-xs text-blue-600">sur 167 jours</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100">
                        <i class="fas fa-calendar-times text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Absences</p>
                        <p class="text-2xl font-bold text-gray-900">25</p>
                        <p class="text-xs text-red-600">12 non justifiées</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Retards</p>
                        <p class="text-2xl font-bold text-gray-900">8</p>
                        <p class="text-xs text-yellow-600">Cette année</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques d'évolution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Évolution mensuelle -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution du Taux de Présence</h3>
                <canvas id="evolutionChart" width="400" height="200"></canvas>
            </div>
            
            <!-- Répartition par type de cours -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Présence par Type de Cours</h3>
                <canvas id="typeCoursChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Assiduité par matière -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Assiduité par Matière</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Heures Prévues</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Heures Présentes</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Absences</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Taux de Présence</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Note d'Assiduité</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-calculator text-blue-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-900">Mathématiques</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">84h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">76h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-600">8h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: 90%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">90%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    A- (18/20)
                                </span>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-atom text-purple-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-900">Physique</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">56h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">48h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-600">8h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 86%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">86%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    B+ (17/20)
                                </span>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-book text-green-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-900">Français</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">70h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">58h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-600">12h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-red-500 h-2 rounded-full" style="width: 83%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">83%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    B (15/20)
                                </span>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-globe text-blue-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-900">Anglais</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">56h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">52h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-600">4h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: 93%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">93%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    A (19/20)
                                </span>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-laptop text-indigo-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-900">Informatique</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">42h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">34h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-red-600">8h</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-red-500 h-2 rounded-full" style="width: 81%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">81%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    C+ (13/20)
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Barème de notation -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Barème de Notation d'Assiduité</h3>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600 mb-2">A</div>
                    <div class="text-sm text-green-700">95-100%</div>
                    <div class="text-xs text-green-600 mt-1">18-20/20</div>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600 mb-2">B</div>
                    <div class="text-sm text-blue-700">85-94%</div>
                    <div class="text-xs text-blue-600 mt-1">14-17/20</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <div class="text-2xl font-bold text-yellow-600 mb-2">C</div>
                    <div class="text-sm text-yellow-700">75-84%</div>
                    <div class="text-xs text-yellow-600 mt-1">10-13/20</div>
                </div>
                <div class="text-center p-4 bg-orange-50 rounded-lg">
                    <div class="text-2xl font-bold text-orange-600 mb-2">D</div>
                    <div class="text-sm text-orange-700">65-74%</div>
                    <div class="text-xs text-orange-600 mt-1">6-9/20</div>
                </div>
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <div class="text-2xl font-bold text-red-600 mb-2">F</div>
                    <div class="text-sm text-red-700">< 65%</div>
                    <div class="text-xs text-red-600 mt-1">0-5/20</div>
                </div>
            </div>
        </div>

        <!-- Conseils et recommandations -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Conseils pour Améliorer l'Assiduité
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Points Positifs</h4>
                    <ul class="space-y-1 text-sm text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Excellente assiduité en Anglais (93%)</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Bonne régularité en Mathématiques</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Amélioration notable ce mois (+2.1%)</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Points d'Amélioration</h4>
                    <ul class="space-y-1 text-sm text-gray-700">
                        <li class="flex items-center"><i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>Attention aux absences en Informatique</li>
                        <li class="flex items-center"><i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>Réduire les absences non justifiées</li>
                        <li class="flex items-center"><i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>Améliorer la ponctualité</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="{{ route('parents.absences') }}" class="flex items-center justify-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-calendar-times text-red-600 mr-3"></i>
                    <span class="text-red-900 font-medium">Voir les absences</span>
                </a>
                <a href="{{ route('parents.emploi-du-temps') }}" class="flex items-center justify-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-calendar-alt text-blue-600 mr-3"></i>
                    <span class="text-blue-900 font-medium">Emploi du temps</span>
                </a>
                <a href="#" class="flex items-center justify-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-download text-green-600 mr-3"></i>
                    <span class="text-green-900 font-medium">Exporter PDF</span>
                </a>
                <a href="#" class="flex items-center justify-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-envelope text-purple-600 mr-3"></i>
                    <span class="text-purple-900 font-medium">Contacter l'école</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Données des étudiants
        const etudiants = [
            {
                id: 1,
                nom: 'Marie Dupont',
                classe: '3ème A',
                assiduite: {
                    note_globale: 'B+',
                    note_numerique: '16.5/20',
                    taux_presence: 85.2,
                    evolution_taux: '+2.1%',
                    jours_presents: 142,
                    total_jours: 167,
                    absences: 25,
                    absences_non_justifiees: 12,
                    retards: 8,
                    evolution_mensuelle: [88, 85, 82, 84, 85.2],
                    presence_par_type: [87, 82, 89]
                }
            },
            {
                id: 2,
                nom: 'Axel Tejy',
                classe: '3ème B',
                assiduite: {
                    note_globale: 'A+',
                    note_numerique: '20/20',
                    taux_presence: 100,
                    evolution_taux: '+0%',
                    jours_presents: 167,
                    total_jours: 167,
                    absences: 0,
                    absences_non_justifiees: 0,
                    retards: 0,
                    evolution_mensuelle: [100, 100, 100, 100, 100],
                    presence_par_type: [100, 100, 100]
                }
            }
        ];

        let evolutionChart, typeCoursChart;

        function updateAssiduite() {
            const selectedId = parseInt(document.getElementById('enfantSelect').value);
            const etudiant = etudiants.find(e => e.id === selectedId);
            
            if (!etudiant) return;

            const assiduite = etudiant.assiduite;

            // Mettre à jour la note globale
            document.querySelector('.bg-gradient-to-br .text-2xl').textContent = assiduite.note_globale;
            document.querySelector('.bg-gradient-to-br .text-xs').textContent = assiduite.note_numerique;

            // Mettre à jour les statistiques principales
            const stats = document.querySelectorAll('.grid.grid-cols-1.md\\:grid-cols-4 .text-2xl.font-bold');
            stats[0].textContent = assiduite.taux_presence + '%';
            stats[1].textContent = assiduite.jours_presents;
            stats[2].textContent = assiduite.absences;
            stats[3].textContent = assiduite.retards;

            // Mettre à jour les évolutions
            const evolutions = document.querySelectorAll('.grid.grid-cols-1.md\\:grid-cols-4 .text-xs');
            evolutions[0].textContent = assiduite.evolution_taux + ' vs mois dernier';
            evolutions[1].textContent = 'sur ' + assiduite.total_jours + ' jours';
            evolutions[2].textContent = assiduite.absences_non_justifiees + ' non justifiées';
            evolutions[3].textContent = 'Cette année';

            // Mettre à jour le graphique d'évolution
            if (evolutionChart) {
                evolutionChart.data.datasets[0].data = assiduite.evolution_mensuelle;
                evolutionChart.update();
            }

            // Mettre à jour le graphique par type de cours
            if (typeCoursChart) {
                typeCoursChart.data.datasets[0].data = assiduite.presence_par_type;
                typeCoursChart.update();
            }
        }

        // Initialiser les graphiques
        function initCharts() {
            // Graphique d'évolution mensuelle
            const ctxEvolution = document.getElementById('evolutionChart').getContext('2d');
            evolutionChart = new Chart(ctxEvolution, {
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

            // Graphique par type de cours
            const ctxTypeCours = document.getElementById('typeCoursChart').getContext('2d');
            typeCoursChart = new Chart(ctxTypeCours, {
                type: 'doughnut',
                data: {
                    labels: ['Présentiel', 'E-learning', 'Workshop'],
                    datasets: [{
                        data: [87, 82, 89],
                        backgroundColor: [
                            'rgb(59, 130, 246)',
                            'rgb(139, 92, 246)',
                            'rgb(16, 185, 129)'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Gestionnaire d'événement pour le changement d'étudiant
        document.getElementById('enfantSelect').addEventListener('change', updateAssiduite);

        // Initialiser au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
            updateAssiduite();
        });
    </script>
</body>
</html>
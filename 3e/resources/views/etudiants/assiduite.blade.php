<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Assiduité - Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-900">Mon Assiduité</h1>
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
        <!-- Note d'assiduité globale -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg shadow-lg p-8 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Note d'Assiduité Globale</h2>
                    <p class="text-blue-100">Évaluation de votre présence en cours</p>
                </div>
                <div class="text-center">
                    <div class="text-6xl font-bold mb-2">{{ $noteGlobaleLetter ?? 'N/A' }}</div>
                     <div class="text-xl">{{ $noteAssiduite ?? 0 }}/20</div>
                     <div class="text-sm text-blue-100 mt-1">{{ $appreciationGlobale ?? 'Non évalué' }}</div>
                </div>
            </div>
            
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white bg-opacity-20 rounded-lg p-4">
                    <div class="text-sm text-blue-100">Taux de présence</div>
                    <div class="text-2xl font-bold">{{ $tauxPresence ?? 0 }}%</div>
                </div>
                <div class="bg-white bg-opacity-20 rounded-lg p-4">
                    <div class="text-sm text-blue-100">Retards</div>
                    <div class="text-2xl font-bold">{{ $retardsCount ?? 0 }}</div>
                </div>
                <div class="bg-white bg-opacity-20 rounded-lg p-4">
                    <div class="text-sm text-blue-100">Absences justifiées</div>
                    <div class="text-2xl font-bold">{{ $absencesJustifiees ?? 0 }}/{{ $absentsCount ?? 0 }}</div>
                </div>
            </div>
        </div>

        <!-- Statistiques détaillées -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Graphique d'évolution -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution du Taux de Présence</h3>
                <canvas id="presenceChart" width="400" height="200"></canvas>
            </div>
            
            <!-- Répartition par type de cours -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Présence par Type de Cours</h3>
                <canvas id="typeChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Détail par matière -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Assiduité par Matière</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Présent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Retard</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taux</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($statistiquesParModule as $stat)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @php
                                        $colors = ['bg-blue-500', 'bg-yellow-500', 'bg-green-500', 'bg-purple-500', 'bg-red-500', 'bg-indigo-500'];
                                        $colorIndex = $loop->index % count($colors);
                                    @endphp
                                    <div class="w-3 h-3 {{ $colors[$colorIndex] }} rounded-full mr-3"></div>
                                    <div class="text-sm font-medium text-gray-900">{{ $stat['module']->nom_module }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $stat['total'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium">{{ $stat['presents'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-medium">{{ $stat['absents'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 font-medium">{{ $stat['retards'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        @php
                                            $barColor = 'bg-red-500';
                                            if ($stat['taux'] >= 90) $barColor = 'bg-green-500';
                                            elseif ($stat['taux'] >= 80) $barColor = 'bg-yellow-500';
                                        @endphp
                                        <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $stat['taux'] }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $stat['taux'] }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $noteColor = 'bg-red-100 text-red-800';
                                    if ($stat['taux'] >= 95) $noteColor = 'bg-green-100 text-green-800';
                                    elseif ($stat['taux'] >= 85) $noteColor = 'bg-blue-100 text-blue-800';
                                    elseif ($stat['taux'] >= 75) $noteColor = 'bg-yellow-100 text-yellow-800';
                                    elseif ($stat['taux'] >= 65) $noteColor = 'bg-orange-100 text-orange-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $noteColor }}">
                                    {{ $stat['note_letter'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Aucune donnée d'assiduité disponible
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Barème de notation -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Barème de Notation d'Assiduité</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600 mb-1">A</div>
                    <div class="text-sm text-green-700">95-100%</div>
                    <div class="text-xs text-green-600 mt-1">Excellent</div>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600 mb-1">B</div>
                    <div class="text-sm text-blue-700">85-94%</div>
                    <div class="text-xs text-blue-600 mt-1">Très bien</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <div class="text-2xl font-bold text-yellow-600 mb-1">C</div>
                    <div class="text-sm text-yellow-700">75-84%</div>
                    <div class="text-xs text-yellow-600 mt-1">Bien</div>
                </div>
                <div class="text-center p-4 bg-orange-50 rounded-lg">
                    <div class="text-2xl font-bold text-orange-600 mb-1">D</div>
                    <div class="text-sm text-orange-700">65-74%</div>
                    <div class="text-xs text-orange-600 mt-1">Passable</div>
                </div>
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <div class="text-2xl font-bold text-red-600 mb-1">F</div>
                    <div class="text-sm text-red-700">< 65%</div>
                    <div class="text-xs text-red-600 mt-1">Insuffisant</div>
                </div>
            </div>
        </div>

        <!-- Conseils d'amélioration -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Conseils pour améliorer votre assiduité</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Planifiez vos rendez-vous médicaux en dehors des heures de cours</li>
                        <li>• Justifiez rapidement vos absences avec les documents appropriés</li>
                        <li>• Contactez vos professeurs en cas d'absence prévue</li>
                        <li>• Utilisez les rappels de votre emploi du temps pour éviter les oublis</li>
                        <li>• Maintenez un taux de présence supérieur à 85% pour une bonne note d'assiduité</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Graphique d'évolution du taux de présence
        const ctx1 = document.getElementById('presenceChart').getContext('2d');
        new Chart(ctx1, {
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
        const ctx2 = document.getElementById('typeChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Présentiel', 'E-learning', 'Workshop'],
                datasets: [{
                    data: [87, 82, 89],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(147, 51, 234)',
                        'rgb(34, 197, 94)'
                    ]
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
    </script>
</body>
</html>
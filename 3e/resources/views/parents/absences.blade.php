<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absences de l'enfant - Parent</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <h1 class="text-3xl font-bold text-gray-900">Absences de l'enfant</h1>
                    <p class="text-gray-600 mt-1">Suivi des absences de {{ $enfant->prenom ?? 'votre enfant' }} {{ $enfant->nom ?? '' }}</p>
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
        <!-- Sélection de l'enfant et statistiques -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700">Enfant :</label>
                    <select id="enfantSelect" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Marie Dupont - 3ème A</option>
                        <option value="2">Axel Tejy - 3ème B</option>
                    </select>
                </div>
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-red-600">12</p>
                        <p class="text-sm text-gray-600">Total absences</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">7</p>
                        <p class="text-sm text-gray-600">Justifiées</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-orange-600">5</p>
                        <p class="text-sm text-gray-600">Non justifiées</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtres</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Toutes les périodes</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                        <option value="trimester">Ce trimestre</option>
                        <option value="year">Cette année</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Toutes les matières</option>
                        <option value="math">Mathématiques</option>
                        <option value="physics">Physique</option>
                        <option value="chemistry">Chimie</option>
                        <option value="french">Français</option>
                        <option value="english">Anglais</option>
                        <option value="history">Histoire</option>
                        <option value="geography">Géographie</option>
                        <option value="sport">EPS</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous les statuts</option>
                        <option value="justified">Justifiées</option>
                        <option value="unjustified">Non justifiées</option>
                        <option value="pending">En attente</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de cours</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous les types</option>
                        <option value="presentiel">Présentiel</option>
                        <option value="elearning">E-learning</option>
                        <option value="workshop">Workshop</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end mt-4">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>Filtrer
                </button>
            </div>
        </div>

        <!-- Liste des absences -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Historique des Absences</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motif</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08:00 - 10:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Mathématiques</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">M. Dubois</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-chalkboard-teacher mr-1"></i>Présentiel
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i>Non justifiée
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900" onclick="openJustificationModal(1)">
                                    <i class="fas fa-file-medical mr-1"></i>Justifier
                                </button>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">12/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">13:30 - 15:30</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Physique</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Mme Martin</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-tools mr-1"></i>Workshop
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Justifiée
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rendez-vous médical</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-check mr-1"></i>Traitée
                                </button>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10:15 - 12:15</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Informatique</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">M. Leroy</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-laptop mr-1"></i>E-learning
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>En attente
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Problème technique</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-yellow-600 hover:text-yellow-900">
                                    <i class="fas fa-eye mr-1"></i>Voir détails
                                </button>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/01/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">14:00 - 16:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Français</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Mme Rousseau</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-chalkboard-teacher mr-1"></i>Présentiel
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i>Non justifiée
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900" onclick="openJustificationModal(2)">
                                    <i class="fas fa-file-medical mr-1"></i>Justifier
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Précédent</a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Suivant</a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Affichage de <span class="font-medium">1</span> à <span class="font-medium">10</span> sur <span class="font-medium">12</span> résultats
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Précédent</span>
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">1</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">2</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Suivant</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Résumé mensuel -->
        <div class="mt-8 bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Résumé Mensuel</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <i class="fas fa-calendar-times text-red-600 text-2xl mb-2"></i>
                    <p class="text-2xl font-bold text-red-600">5</p>
                    <p class="text-sm text-red-700">Absences ce mois</p>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <i class="fas fa-percentage text-yellow-600 text-2xl mb-2"></i>
                    <p class="text-2xl font-bold text-yellow-600">85.2%</p>
                    <p class="text-sm text-yellow-700">Taux de présence</p>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <i class="fas fa-trend-up text-blue-600 text-2xl mb-2"></i>
                    <p class="text-2xl font-bold text-blue-600">+2.1%</p>
                    <p class="text-sm text-blue-700">Évolution vs mois dernier</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de justification -->
    <div id="justificationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Justifier l'absence</h3>
                    <button onclick="closeJustificationModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Motif de l'absence</label>
                        <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionner un motif</option>
                            <option value="medical">Rendez-vous médical</option>
                            <option value="illness">Maladie</option>
                            <option value="family">Raisons familiales</option>
                            <option value="transport">Problème de transport</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                        <textarea rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Détails supplémentaires..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Justificatif (optionnel)</label>
                        <input type="file" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" accept=".pdf,.jpg,.jpeg,.png">
                        <p class="text-xs text-gray-500 mt-1">Formats acceptés: PDF, JPG, PNG (max 5MB)</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeJustificationModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                            Envoyer la justification
                        </button>
                    </div>
                </form>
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
                absences: {
                    total: 12,
                    justifiees: 7,
                    non_justifiees: 5,
                    liste: [
                        {
                            date: '15/01/2024',
                            heure: '08:00 - 10:00',
                            matiere: 'Mathématiques',
                            professeur: 'M. Dubois',
                            type: 'Présentiel',
                            statut: 'Non justifiée',
                            motif: '-'
                        },
                        {
                            date: '12/01/2024',
                            heure: '13:30 - 15:30',
                            matiere: 'Physique',
                            professeur: 'Mme Martin',
                            type: 'Workshop',
                            statut: 'Justifiée',
                            motif: 'Rendez-vous médical'
                        }
                    ]
                }
            },
            {
                id: 2,
                nom: 'Axel Tejy',
                classe: '3ème B',
                absences: {
                    total: 0,
                    justifiees: 0,
                    non_justifiees: 0,
                    liste: []
                }
            }
        ];

        function updateAbsences() {
            const selectedId = parseInt(document.getElementById('enfantSelect').value);
            const etudiant = etudiants.find(e => e.id === selectedId);
            
            if (!etudiant) return;

            // Mettre à jour les statistiques
            document.querySelector('.grid.grid-cols-3 .text-red-600').textContent = etudiant.absences.total;
            document.querySelector('.grid.grid-cols-3 .text-green-600').textContent = etudiant.absences.justifiees;
            document.querySelector('.grid.grid-cols-3 .text-orange-600').textContent = etudiant.absences.non_justifiees;

            // Mettre à jour le tableau des absences
            const tbody = document.querySelector('tbody');
            tbody.innerHTML = '';

            if (etudiant.absences.liste.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                            <p>Aucune absence enregistrée pour cet étudiant</p>
                        </td>
                    </tr>
                `;
                return;
            }

            etudiant.absences.liste.forEach((absence, index) => {
                const typeClass = absence.type === 'Présentiel' ? 'bg-blue-100 text-blue-800' :
                                 absence.type === 'E-learning' ? 'bg-purple-100 text-purple-800' :
                                 'bg-green-100 text-green-800';
                
                const typeIcon = absence.type === 'Présentiel' ? 'fas fa-chalkboard-teacher' :
                                absence.type === 'E-learning' ? 'fas fa-laptop' :
                                'fas fa-tools';

                const statutClass = absence.statut === 'Justifiée' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                const statutIcon = absence.statut === 'Justifiée' ? 'fas fa-check' : 'fas fa-times';

                const actionButton = absence.statut === 'Justifiée' ? 
                    `<button class="text-gray-400 cursor-not-allowed">
                        <i class="fas fa-check mr-1"></i>Traitée
                    </button>` :
                    `<button class="text-blue-600 hover:text-blue-900" onclick="openJustificationModal(${index + 1})">
                        <i class="fas fa-file-medical mr-1"></i>Justifier
                    </button>`;

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${absence.date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${absence.heure}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${absence.matiere}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${absence.professeur}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${typeClass}">
                                <i class="${typeIcon} mr-1"></i>${absence.type}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statutClass}">
                                <i class="${statutIcon} mr-1"></i>${absence.statut}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${absence.motif}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            ${actionButton}
                        </td>
                    </tr>
                `;
            });
        }

        // Gestionnaire d'événement pour le changement d'étudiant
        document.getElementById('enfantSelect').addEventListener('change', updateAbsences);

        // Initialiser avec le premier étudiant
        document.addEventListener('DOMContentLoaded', function() {
            updateAbsences();
        });

        function openJustificationModal(absenceId) {
            document.getElementById('justificationModal').classList.remove('hidden');
        }

        function closeJustificationModal() {
            document.getElementById('justificationModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('justificationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeJustificationModal();
            }
        });
    </script>
</body>
</html>
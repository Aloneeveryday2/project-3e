<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du temps de l'enfant - Parent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .cours-presentiel { background: linear-gradient(135deg, #3B82F6, #1E40AF); }
        .cours-elearning { background: linear-gradient(135deg, #8B5CF6, #6D28D9); }
        .cours-workshop { background: linear-gradient(135deg, #10B981, #047857); }
        .cours-pause { background: linear-gradient(135deg, #F59E0B, #D97706); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Emploi du temps de l'enfant</h1>
                    <p class="text-gray-600 mt-1">Planning de <span id="enfantNom">Marie Dupont</span> - Classe <span id="enfantClasse">3ème A</span></p>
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
        <!-- Sélection de l'enfant et navigation -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700">Enfant :</label>
                    <select id="enfantSelect" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($etudiants as $index => $etudiant)
                            <option value="{{ $index }}" {{ $index == 0 ? 'selected' : '' }}>
                                {{ $etudiant->user->prenom ?? 'Prénom' }} {{ $etudiant->user->nom ?? 'Nom' }} - {{ $etudiant->classe->nom ?? 'Classe non assignée' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button id="prevWeek" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        <i class="fas fa-chevron-left mr-2"></i>Semaine précédente
                    </button>
                    <span id="currentWeek" class="text-lg font-semibold text-gray-900">Semaine du 15 au 19 Janvier 2024</span>
                    <button id="nextWeek" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Semaine suivante<i class="fas fa-chevron-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Légende des types de cours -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Types de cours</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 rounded cours-presentiel"></div>
                    <span class="text-sm font-medium text-gray-700">Présentiel</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 rounded cours-elearning"></div>
                    <span class="text-sm font-medium text-gray-700">E-learning</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 rounded cours-workshop"></div>
                    <span class="text-sm font-medium text-gray-700">Workshop</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 rounded cours-pause"></div>
                    <span class="text-sm font-medium text-gray-700">Pause/Récréation</span>
                </div>
            </div>
        </div>

        <!-- Emploi du temps -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Planning Hebdomadaire</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Horaire</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Lundi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Mardi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Mercredi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jeudi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Vendredi</th>
                        </tr>
                    </thead>
                    <tbody id="emploiDuTempsTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Le contenu sera généré dynamiquement par JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Informations complémentaires -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Statistiques de la semaine -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistiques de la semaine</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total d'heures de cours</span>
                        <span class="font-semibold text-gray-900">28h</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Cours en présentiel</span>
                        <span class="font-semibold text-blue-600">18h (64%)</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Cours en e-learning</span>
                        <span class="font-semibold text-purple-600">6h (21%)</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Workshops</span>
                        <span class="font-semibold text-green-600">4h (15%)</span>
                    </div>
                </div>
            </div>

            <!-- Prochains cours importants -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Prochains cours importants</h3>
                <div class="space-y-3">
                    <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-flask text-blue-600"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-blue-900">Contrôle de Chimie</p>
                            <p class="text-xs text-blue-700">Lundi 22/01 - 10h15 (Workshop)</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-3 bg-green-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-presentation text-green-600"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-900">Exposé d'Histoire</p>
                            <p class="text-xs text-green-700">Mardi 23/01 - 10h15 (Présentiel)</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-3 bg-purple-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-laptop-code text-purple-600"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-purple-900">Projet Informatique</p>
                            <p class="text-xs text-purple-700">Mardi 23/01 - 08h00 (E-learning)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="mt-8 bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions rapides</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('parents.absences') }}" class="flex items-center justify-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-calendar-times text-red-600 mr-3"></i>
                    <span class="text-red-900 font-medium">Voir les absences</span>
                </a>
                <a href="{{ route('parents.assiduite') }}" class="flex items-center justify-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                    <span class="text-blue-900 font-medium">Rapport d'assiduité</span>
                </a>
                <a href="#" class="flex items-center justify-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-download text-green-600 mr-3"></i>
                    <span class="text-green-900 font-medium">Exporter PDF</span>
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
                emploi_du_temps: {
                    lundi: [
                        {heure: '08:00-09:00', matiere: 'Mathématiques', professeur: 'M. Dubois', lieu: 'Salle 101', type: 'Présentiel'},
                        {heure: '09:15-10:15', matiere: 'Français', professeur: 'Mme Leroy', lieu: 'Salle 205', type: 'Présentiel'},
                        {heure: '10:30-11:30', matiere: 'Anglais', professeur: 'M. Smith', lieu: 'En ligne', type: 'E-learning'},
                        {heure: '11:15-12:15', matiere: 'Chimie', professeur: 'M. Bernard', lieu: 'Labo 2', type: 'Workshop'}
                    ],
                    mardi: [
                        {heure: '08:00-09:00', matiere: 'Physique', professeur: 'Mme Martin', lieu: 'Labo 1', type: 'Workshop'},
                        {heure: '09:15-10:15', matiere: 'Histoire', professeur: 'Mme Durand', lieu: 'Salle 203', type: 'Présentiel'}
                    ],
                    mercredi: [],
                    jeudi: [
                        {heure: '10:30-11:30', matiere: 'Géographie', professeur: 'M. Moreau', lieu: 'En ligne', type: 'E-learning'},
                        {heure: '11:15-12:15', matiere: 'EPS', professeur: 'M. Petit', lieu: 'Gymnase', type: 'Présentiel'}
                    ],
                    vendredi: [
                        {heure: '08:00-09:00', matiere: 'SVT', professeur: 'Mme Blanc', lieu: 'Salle 301', type: 'Présentiel'}
                    ]
                }
            },
            {
                id: 2,
                nom: 'Axel Tejy',
                classe: '3ème B',
                emploi_du_temps: {
                    lundi: [
                        {heure: '08:00-09:00', matiere: 'Informatique', professeur: 'M. Tech', lieu: 'Salle Info', type: 'Présentiel'},
                        {heure: '09:15-10:15', matiere: 'Mathématiques', professeur: 'M. Calc', lieu: 'Salle 102', type: 'Présentiel'}
                    ],
                    mardi: [
                        {heure: '08:00-09:00', matiere: 'Français', professeur: 'Mme Littéraire', lieu: 'Salle 206', type: 'Présentiel'}
                    ],
                    mercredi: [],
                    jeudi: [
                        {heure: '10:30-11:30', matiere: 'Anglais', professeur: 'M. English', lieu: 'En ligne', type: 'E-learning'}
                    ],
                    vendredi: [
                        {heure: '08:00-09:00', matiere: 'Sciences', professeur: 'M. Science', lieu: 'Labo 3', type: 'Workshop'}
                    ]
                }
            }
        ];

        function updateEmploiDuTemps() {
            const selectedId = parseInt(document.getElementById('enfantSelect').value);
            const etudiant = etudiants.find(e => e.id === selectedId);
            
            if (!etudiant) return;

            // Mettre à jour le nom et la classe dans le header
            document.getElementById('enfantNom').textContent = etudiant.nom;
            document.getElementById('enfantClasse').textContent = etudiant.classe;

            const emploi = etudiant.emploi_du_temps;
            const jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
            const heures = ['08:00-09:00', '09:15-10:15', '10:30-11:30', '11:15-12:15'];

            // Vider le tableau
            const tbody = document.getElementById('emploiDuTempsTableBody');
            tbody.innerHTML = '';

            heures.forEach(heure => {
                const row = document.createElement('tr');
                
                // Colonne heure
                const heureCell = document.createElement('td');
                heureCell.className = 'px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50';
                heureCell.innerHTML = heure.replace('-', '<br>');
                row.appendChild(heureCell);

                // Colonnes jours
                jours.forEach(jour => {
                    const cell = document.createElement('td');
                    cell.className = 'px-2 py-2';
                    
                    const cours = emploi[jour].find(c => c.heure === heure);
                    
                    if (cours) {
                        const typeClass = cours.type === 'Présentiel' ? 'cours-presentiel' :
                                         cours.type === 'E-learning' ? 'cours-elearning' :
                                         'cours-workshop';
                        
                        const typeIcon = cours.type === 'Présentiel' ? 'fas fa-chalkboard-teacher' :
                                        cours.type === 'E-learning' ? 'fas fa-laptop' :
                                        'fas fa-tools';

                        cell.innerHTML = `
                            <div class="${typeClass} text-white p-3 rounded-lg text-center text-sm">
                                <div class="font-semibold">${cours.matiere}</div>
                                <div class="text-xs opacity-90">${cours.professeur}</div>
                                <div class="text-xs opacity-75">${cours.lieu}</div>
                                <div class="text-xs opacity-75 mt-1">
                                    <i class="${typeIcon} mr-1"></i>${cours.type}
                                </div>
                            </div>
                        `;
                    } else {
                        cell.innerHTML = `
                            <div class="text-center text-gray-500 text-sm py-8">
                                <i class="fas fa-calendar-times text-2xl mb-2"></i>
                                <div>Pas de cours</div>
                            </div>
                        `;
                    }
                    
                    row.appendChild(cell);
                });

                tbody.appendChild(row);
            });
        }

        // Navigation entre les semaines
        document.getElementById('prevWeek').addEventListener('click', function() {
            // Logique pour charger la semaine précédente
            console.log('Chargement de la semaine précédente...');
        });

        document.getElementById('nextWeek').addEventListener('click', function() {
            // Logique pour charger la semaine suivante
            console.log('Chargement de la semaine suivante...');
        });

        // Gestionnaire d'événement pour le changement d'étudiant
        document.getElementById('enfantSelect').addEventListener('change', updateEmploiDuTemps);

        // Initialiser au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            updateEmploiDuTemps();
        });
    </script>
</body>
</html>
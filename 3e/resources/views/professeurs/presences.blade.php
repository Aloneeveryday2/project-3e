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
                    <h1 class="text-2xl font-bold text-gray-900">Gestion des Présences</h1>
                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-600">
                        <span><strong>Module:</strong> {{ $seance->module->nom ?? 'Module' }}</span>
                        <span><strong>Classe:</strong> {{ $seance->classe->nom ?? 'Classe' }}</span>
                        <span><strong>Date:</strong> {{ $seance->date ? $seance->date->format('d/m/Y') : 'Date non définie' }} à {{ $seance->heure_debut ? $seance->heure_debut->format('H:i') : 'Heure non définie' }}</span>
                        <span><strong>Salle:</strong> {{ $seance->salle ?? 'Non définie' }}</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @if(!$modificationPossible)
                        <div class="bg-red-100 text-red-800 px-3 py-2 rounded-lg text-sm font-medium">
                            <i class="fas fa-lock mr-2"></i>
                            Modification verrouillée (> 2 semaines)
                        </div>
                    @endif
                    <a href="{{ route('professeur.seances') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux séances
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Contenu principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            @php
                $totalEtudiants = $seance->classe->etudiants->count();
                $presencesEnregistrees = $seance->presences->count();
                $presents = $seance->presences->where('statut', 'present')->count();
                $retards = $seance->presences->where('statut', 'retard')->count();
                $absents = $seance->presences->where('statut', 'absent')->count();
                $tauxPresence = $presencesEnregistrees > 0 ? round((($presents + $retards) / $presencesEnregistrees) * 100) : 0;
            @endphp
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Étudiants</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalEtudiants }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Présents</p>
                        <p class="text-2xl font-semibold text-green-600">{{ $presents }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Retards</p>
                        <p class="text-2xl font-semibold text-yellow-600">{{ $retards }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-times text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Absents</p>
                        <p class="text-2xl font-semibold text-red-600">{{ $absents }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de saisie des présences -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Liste des Étudiants</h2>
                @if($modificationPossible)
                    <div class="flex space-x-2">
                        <button type="button" onclick="marquerTous('present')" class="bg-green-100 hover:bg-green-200 text-green-800 px-3 py-1 rounded text-sm transition-colors">
                            Tous présents
                        </button>
                        <button type="button" onclick="marquerTous('absent')" class="bg-red-100 hover:bg-red-200 text-red-800 px-3 py-1 rounded text-sm transition-colors">
                            Tous absents
                        </button>
                    </div>
                @endif
            </div>
            
            <form method="POST" action="{{ route('professeur.seances.presences.store', $seance) }}" id="presenceForm">
                @csrf
                <div class="divide-y divide-gray-200">
                    @foreach($seance->classe->etudiants as $etudiant)
                        @php
                            $presence = $seance->presences->where('etudiant_id', $etudiant->etudiant_id)->first();
                            $statutActuel = $presence ? $presence->statut : null;
                        @endphp
                        
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-600">{{ substr($etudiant->user->prenom, 0, 1) }}{{ substr($etudiant->user->nom, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900">{{ $etudiant->user->prenom }} {{ $etudiant->user->nom }}</h3>
                                        <p class="text-sm text-gray-500">{{ $etudiant->matricule }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    @if($modificationPossible)
                                        <div class="flex space-x-2">
                                            <label class="inline-flex items-center">
                                                <input type="radio" 
                                                       name="presences[{{ $etudiant->etudiant_id }}]" 
                                                       value="present" 
                                                       class="form-radio text-green-600 focus:ring-green-500"
                                                       {{ $statutActuel === 'present' ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-green-700">Présent</span>
                                            </label>
                                            
                                            <label class="inline-flex items-center">
                                                <input type="radio" 
                                                       name="presences[{{ $etudiant->etudiant_id }}]" 
                                                       value="retard" 
                                                       class="form-radio text-yellow-600 focus:ring-yellow-500"
                                                       {{ $statutActuel === 'retard' ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-yellow-700">Retard</span>
                                            </label>
                                            
                                            <label class="inline-flex items-center">
                                                <input type="radio" 
                                                       name="presences[{{ $etudiant->etudiant_id }}]" 
                                                       value="absent" 
                                                       class="form-radio text-red-600 focus:ring-red-500"
                                                       {{ $statutActuel === 'absent' ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-red-700">Absent</span>
                                            </label>
                                        </div>
                                    @else
                                        <div class="text-sm">
                                            @if($statutActuel)
                                                @php
                                                    $statusColors = [
                                                        'present' => 'bg-green-100 text-green-800',
                                                        'retard' => 'bg-yellow-100 text-yellow-800',
                                                        'absent' => 'bg-red-100 text-red-800'
                                                    ];
                                                    $statusLabels = [
                                                        'present' => 'Présent',
                                                        'retard' => 'Retard',
                                                        'absent' => 'Absent'
                                                    ];
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$statutActuel] }}">
                                                    {{ $statusLabels[$statutActuel] }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Non renseigné
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($modificationPossible)
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="resetForm()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                                Réinitialiser
                            </button>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                <i class="fas fa-save mr-2"></i>
                                Enregistrer les présences
                            </button>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<script>
function marquerTous(statut) {
    const radios = document.querySelectorAll(`input[type="radio"][value="${statut}"]`);
    radios.forEach(radio => {
        radio.checked = true;
    });
    updateStatistics();
}

function resetForm() {
    const radios = document.querySelectorAll('input[type="radio"]');
    radios.forEach(radio => {
        radio.checked = false;
    });
    updateStatistics();
}

function updateStatistics() {
    const presents = document.querySelectorAll('input[type="radio"][value="present"]:checked').length;
    const retards = document.querySelectorAll('input[type="radio"][value="retard"]:checked').length;
    const absents = document.querySelectorAll('input[type="radio"][value="absent"]:checked').length;
    const total = document.querySelectorAll('input[type="radio"][value="present"]').length;
    
    // Mettre à jour les affichages
    const presentsElement = document.querySelector('.text-green-600').closest('.bg-white').querySelector('.text-2xl');
    const retardsElement = document.querySelector('.text-yellow-600').closest('.bg-white').querySelector('.text-2xl');
    const absentsElement = document.querySelector('.text-red-600').closest('.bg-white').querySelector('.text-2xl');
    
    if (presentsElement) presentsElement.textContent = presents;
    if (retardsElement) retardsElement.textContent = retards;
    if (absentsElement) absentsElement.textContent = absents;
}

// Ajouter des écouteurs d'événements pour tous les boutons radio
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[type="radio"]');
    radios.forEach(radio => {
        radio.addEventListener('change', updateStatistics);
    });
});
</script>
</body>
</html>



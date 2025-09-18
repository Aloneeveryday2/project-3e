<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gestion Emploi du Temps</title>
        <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Gestion Emploi du Temps</h1>
                    <p class="text-sm text-gray-600">Niveau: {{ $coordinateur->niveau->nom ?? 'Non défini' }}</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="ouvrirModalSeance()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Ajouter Séance
                    </button>
                    <a href="{{ route('coordinateurs.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Retour Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" action="{{ route('coordinateurs.emploi-du-temps') }}" class="flex flex-wrap gap-4 items-end">
                <div class="min-w-48">
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                    <select name="classe_id" id="classe_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}" {{ request('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="min-w-48">
                    <label for="semaine" class="block text-sm font-medium text-gray-700 mb-2">Semaine</label>
                    <input type="week" name="semaine" id="semaine" value="{{ request('semaine', now()->format('Y-\WW')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="min-w-48">
                    <label for="module_id" class="block text-sm font-medium text-gray-700 mb-2">Module</label>
                    <select name="module_id" id="module_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->module_id }}" {{ request('module_id') == $module->module_id ? 'selected' : '' }}>
                                {{ $module->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Filtrer
                    </button>
                    <a href="{{ route('coordinateurs.emploi-du-temps') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- Vue calendrier -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Emploi du Temps - Semaine du {{ $semaineDebut->format('d/m/Y') }}</h3>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('coordinateurs.emploi-du-temps', array_merge(request()->query(), ['semaine' => $semainePrecedente->format('Y-\WW')])) }}" class="p-2 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                        <span class="text-sm text-gray-600">{{ $semaineDebut->format('d/m') }} - {{ $semaineFin->format('d/m/Y') }}</span>
                        <a href="{{ route('coordinateurs.emploi-du-temps', array_merge(request()->query(), ['semaine' => $semaineSuivante->format('Y-\WW')])) }}" class="p-2 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="w-20 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                                @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $jour)
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $jour }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($creneauxHoraires as $debut => $fin)
                            <tr>
                                <td class="px-4 py-8 text-sm font-medium text-gray-900 bg-gray-50">
                                    {{ $debut }}
                                    <br>
                                    <span class="text-xs text-gray-500">{{ $fin }}</span>
                                </td>
                                @for($jour = 1; $jour <= 6; $jour++)
                                    @php
                                        $dateJour = $semaineDebut->copy()->addDays($jour - 1);
                                        $seance = $emploiDuTemps->where('date_cours', $dateJour->toDateString())
                                                                ->where('heure_debut', 'like', $debut.'%')
                                                                ->first();
                                    @endphp
                                    <td class="px-4 py-8 text-sm border-l border-gray-200 relative group">
                                        @if($seance)
                                            <div class="bg-blue-100 border-l-4 border-blue-500 p-3 rounded-r-lg hover:bg-blue-200 transition-colors cursor-pointer" onclick="ouvrirModalSeance({{ $seance->edt_id }})">
                                                <div class="font-medium text-blue-900">{{ $seance->module->nom ?? 'Module' }}</div>
                                                <div class="text-xs text-blue-700 mt-1">{{ $seance->classe->nom ?? 'Classe' }}</div>
                                                <div class="text-xs text-blue-600 mt-1">{{ $seance->professeur->user->prenom ?? '' }} {{ $seance->professeur->user->nom ?? '' }}</div>
                                                <div class="text-xs text-blue-600">{{ $seance->salle ?? 'Salle non définie' }}</div>
                                                <div class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded mt-1 inline-block">
                                                    {{ ucfirst($seance->statut) }}
                                                </div>
                                            </div>
                                            <!-- Actions au survol -->
                                            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <div class="flex space-x-1">
                                                    <button onclick="modifierSeance({{ $seance->edt_id }})" class="p-1 bg-white rounded shadow hover:bg-gray-50" title="Modifier">
                                                        <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </button>
                                                    <button onclick="supprimerSeance({{ $seance->edt_id }})" class="p-1 bg-white rounded shadow hover:bg-red-50" title="Supprimer">
                                                        <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            <div class="h-16 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center hover:border-blue-400 hover:bg-blue-50 transition-colors cursor-pointer" onclick="ajouterSeance({{ $jour }}, '{{ $debut }}')">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Séance -->
<div id="seanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4">Ajouter une séance</h3>
            <form id="seanceForm" method="POST" action="{{ route('coordinateurs.emploi-du-temps.store') }}">
                @csrf
                <input type="hidden" id="seance_id" name="seance_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="classe_id_modal" class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                        <select id="classe_id_modal" name="classe_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->classe_id }}">{{ $classe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="module_id_modal" class="block text-sm font-medium text-gray-700 mb-2">Module *</label>
                        <select id="module_id_modal" name="module_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner un module</option>
                            @foreach($modules as $module)
                                <option value="{{ $module->module_id }}">{{ $module->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="professeur_id" class="block text-sm font-medium text-gray-700 mb-2">Professeur</label>
                        <select id="professeur_id" name="professeur_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}">{{ $professeur->user->prenom }} {{ $professeur->user->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="type_seance" class="block text-sm font-medium text-gray-700 mb-2">Type de séance *</label>
                        <select id="type_seance" name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner un type</option>
                            <option value="cours_en_presentiel">Cours en présentiel</option>
                            <option value="e-learning">E-learning</option>
                            <option value="workshop">Workshop</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" name="date" id="date" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" >
                    </div>
                    
                    <div>
                        <label for="heure_debut" class="block text-sm font-medium text-gray-700 mb-2">Heure début *</label>
                        <input type="time" id="heure_debut" name="heure_debut" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label for="heure_fin" class="block text-sm font-medium text-gray-700 mb-2">Heure fin *</label>
                        <input type="time" id="heure_fin" name="heure_fin" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">Salle</label>
                        <input type="text" id="salle" name="salle" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Ex: A101, Lab Info...">
                    </div>
                </div>
                
               
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="fermerModalSeance()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <span id="submitText">Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function ajouterSeance(jour, heureDebut) {
    // Ouvrir le modal d'ajout de séance
    const modal = document.getElementById('seanceModal');
    const titre = document.getElementById('modalTitle');
    const form = document.getElementById('seanceForm');
    const submitText = document.getElementById('submitText');
    
    // Configurer le modal pour l'ajout
    titre.textContent = 'Ajouter une séance';
    if (submitText) submitText.textContent = 'Ajouter';
    form.action = '{{ route("coordinateurs.emploi-du-temps.store") }}';
    form.method = 'POST';
    
    // Pré-remplir les champs si ils existent
    const jourField = document.getElementById('');
    const heureField = document.getElementById('heure_debut');
    if (jourField) jourField.value = jour;
    if (heureField) heureField.value = heureDebut;
    
    // Afficher le modal
    modal.classList.remove('hidden');
}

function fermerModalSeance() {
    const modal = document.getElementById('seanceModal');
    modal.classList.add('hidden');
    
    // Réinitialiser le formulaire
    document.getElementById('seanceForm').reset();
}

function ouvrirModalSeance(seanceId) {
    // Fonction pour éditer une séance existante
    console.log('Édition de la séance:', seanceId);
    // TODO: Implémenter l'édition de séance
}
</script>
</body>
</html>


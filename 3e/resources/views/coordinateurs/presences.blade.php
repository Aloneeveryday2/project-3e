<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Saisie des Présences</h1>
                    <p class="text-sm text-gray-600">Niveau: {{ $coordinateur->niveau->nom ?? 'Non défini' }}</p>
                </div>
                <a href="{{ route('coordinateurs.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Sélection de séance -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Sélectionner une séance</h3>
            <form method="GET" action="{{ route('coordinateurs.presences') }}" class="flex flex-wrap gap-4 items-end">
                <div class="min-w-48">
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                    <select name="classe_id" id="classe_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" onchange="chargerSeances()">
                        <option value="">Sélectionner une classe</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}" {{ request('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="min-w-48">
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" name="date" id="date" value="{{ request('date', now()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" onchange="chargerSeances()">
                </div>
                
                <div class="min-w-64">
                    <label for="seance_id" class="block text-sm font-medium text-gray-700 mb-2">Séance</label>
                    <select name="seance_id" id="seance_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner une séance</option>
                        @if(request('seance_id') && $seanceSelectionnee)
                            <option value="{{ $seanceSelectionnee->seance_id }}" selected>
                                {{ $seanceSelectionnee->module->nom }} - {{ $seanceSelectionnee->heure_debut }} à {{ $seanceSelectionnee->heure_fin }}
                                ({{ ucfirst($seanceSelectionnee->type_seance) }})
                            </option>
                        @endif
                    </select>
                </div>
                
                <div class="flex space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        Charger la liste
                    </button>
                </div>
            </form>
        </div>

        @if($seanceSelectionnee && $etudiants)
            <!-- Informations de la séance -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Séance</h4>
                        <p class="text-lg font-semibold text-gray-900">{{ $seanceSelectionnee->module->nom }}</p>
                        <p class="text-sm text-gray-600">{{ ucfirst($seanceSelectionnee->type_seance) }}</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Horaire</h4>
                        <p class="text-lg font-semibold text-gray-900">{{ $seanceSelectionnee->heure_debut }} - {{ $seanceSelectionnee->heure_fin }}</p>
                        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse(request('date'))->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Professeur</h4>
                        <p class="text-lg font-semibold text-gray-900">{{ $seanceSelectionnee->professeur->user->prenom }} {{ $seanceSelectionnee->professeur->user->nom }}</p>
                        <p class="text-sm text-gray-600">{{ $seanceSelectionnee->salle ?? 'Salle non définie' }}</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire de présences -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Liste de Présence - {{ $seanceSelectionnee->classe->nom }}</h3>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="marquerTousPresents()" class="text-sm bg-green-100 text-green-700 px-3 py-1 rounded hover:bg-green-200 transition-colors">
                                    Tous présents
                                </button>
                                <button type="button" onclick="marquerTousAbsents()" class="text-sm bg-red-100 text-red-700 px-3 py-1 rounded hover:bg-red-200 transition-colors">
                                    Tous absents
                                </button>
                            </div>
                            <span class="text-sm text-gray-500">{{ $etudiants->count() }} étudiants</span>
                        </div>
                    </div>
                </div>
                
                <form id="presenceForm" method="POST" action="{{ route('coordinateurs.presences.store') }}">
                    @csrf
                    <input type="hidden" name="seance_id" value="{{ $seanceSelectionnee->seance_id }}">
                    <input type="hidden" name="date" value="{{ request('date') }}">
                    
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($etudiants as $etudiant)
                                @php
                                    $presenceExistante = $presences->where('etudiant_id', $etudiant->etudiant_id)->first();
                                    $statut = $presenceExistante ? $presenceExistante->statut : 'present';
                                @endphp
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            @if($etudiant->user->photo)
                                                <img class="h-12 w-12 rounded-full object-cover" src="{{ Storage::url($etudiant->user->photo) }}" alt="{{ $etudiant->user->prenom }} {{ $etudiant->user->nom }}">
                                            @else
                                                <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                                    <span class="text-white font-medium text-lg">
                                                        {{ substr($etudiant->user->prenom, 0, 1) }}{{ substr($etudiant->user->nom, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">{{ $etudiant->user->prenom }} {{ $etudiant->user->nom }}</h4>
                                            <p class="text-sm text-gray-500">{{ $etudiant->matricule }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <!-- Statut de présence -->
                                        <div class="flex items-center space-x-2">
                                            <label class="flex items-center">
                                                <input type="radio" name="presences[{{ $etudiant->etudiant_id }}]" value="present" 
                                                       {{ $statut === 'present' ? 'checked' : '' }}
                                                       class="form-radio h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300">
                                                <span class="ml-2 text-sm text-green-700">Présent</span>
                                            </label>
                                            
                                            <label class="flex items-center">
                                                <input type="radio" name="presences[{{ $etudiant->etudiant_id }}]" value="absent" 
                                                       {{ $statut === 'absent' ? 'checked' : '' }}
                                                       class="form-radio h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                                                <span class="ml-2 text-sm text-red-700">Absent</span>
                                            </label>
                                            
                                            <label class="flex items-center">
                                                <input type="radio" name="presences[{{ $etudiant->etudiant_id }}]" value="retard" 
                                                       {{ $statut === 'retard' ? 'checked' : '' }}
                                                       class="form-radio h-4 w-4 text-yellow-600 focus:ring-yellow-500 border-gray-300">
                                                <span class="ml-2 text-sm text-yellow-700">Retard</span>
                                            </label>
                                        </div>
                                        
                                        <!-- Motif -->
                                        <div class="w-48">
                                            <input type="text" name="motifs[{{ $etudiant->etudiant_id }}]" 
                                                   value="{{ $presenceExistante ? $presenceExistante->motif : '' }}"
                                                   placeholder="Motif (optionnel)" 
                                                   class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        
                                        <!-- Indicateur de modification -->
                                        @if($presenceExistante)
                                            <div class="flex items-center text-xs text-blue-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Déjà saisi
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="presences[{{ $etudiant->etudiant_id }}][etudiant_id]" value="{{ $etudiant->etudiant_id }}">
                            @endforeach
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center space-x-4">
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium">Résumé:</span>
                                    <span id="countPresent" class="text-green-600 font-medium">0 présents</span>,
                                    <span id="countAbsent" class="text-red-600 font-medium">0 absents</span>,
                                    <span id="countRetard" class="text-yellow-600 font-medium">0 retards</span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <button type="button" onclick="resetForm()" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                                    Réinitialiser
                                </button>
                                <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Enregistrer les présences
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Sélectionnez une séance</h3>
                <p class="text-gray-500">Choisissez une classe, une date et une séance pour commencer la saisie des présences.</p>
            </div>
        @endif
    </div>
</div>

<script>
function chargerSeances() {
    const classeId = document.getElementById('classe_id').value;
    const date = document.getElementById('date').value;
    const seanceSelect = document.getElementById('seance_id');
    
    if (!classeId || !date) {
        seanceSelect.innerHTML = '<option value="">Sélectionner une séance</option>';
        return;
    }
    
    fetch(`/coordinateur/seances/par-classe-date?classe_id=${classeId}&date=${date}`)
        .then(response => response.json())
        .then(data => {
            seanceSelect.innerHTML = '<option value="">Sélectionner une séance</option>';
            data.forEach(seance => {
                const option = document.createElement('option');
                option.value = seance.seance_id;
                option.textContent = `${seance.module.nom} - ${seance.heure_debut} à ${seance.heure_fin} (${seance.type_seance})`;
                seanceSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur:', error);
            seanceSelect.innerHTML = '<option value="">Erreur lors du chargement</option>';
        });
}

function marquerTousPresents() {
    const radios = document.querySelectorAll('input[type="radio"][value="present"]');
    radios.forEach(radio => {
        radio.checked = true;
    });
    updateCounts();
}

function marquerTousAbsents() {
    const radios = document.querySelectorAll('input[type="radio"][value="absent"]');
    radios.forEach(radio => {
        radio.checked = true;
    });
    updateCounts();
}

function resetForm() {
    const radios = document.querySelectorAll('input[type="radio"][value="present"]');
    radios.forEach(radio => {
        radio.checked = true;
    });
    
    const justifications = document.querySelectorAll('input[name*="[justification]"]');
    justifications.forEach(input => {
        input.value = '';
    });
    
    updateCounts();
}

function updateCounts() {
    const presents = document.querySelectorAll('input[type="radio"][value="present"]:checked').length;
    const absents = document.querySelectorAll('input[type="radio"][value="absent"]:checked').length;
    const retards = document.querySelectorAll('input[type="radio"][value="retard"]:checked').length;
    
    document.getElementById('countPresent').textContent = `${presents} présents`;
    document.getElementById('countAbsent').textContent = `${absents} absents`;
    document.getElementById('countRetard').textContent = `${retards} retards`;
}

// Écouter les changements de statut
document.addEventListener('change', function(e) {
    if (e.target.type === 'radio' && e.target.name.includes('[statut]')) {
        updateCounts();
    }
});

// Soumission du formulaire
document.getElementById('presenceForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Présences enregistrées avec succès!');
            // Optionnel: recharger la page ou rediriger
            location.reload();
        } else {
            alert('Erreur lors de l\'enregistrement: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'enregistrement des présences');
    });
});

// Initialiser les compteurs au chargement
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('presenceForm')) {
        updateCounts();
    }
});
</script>
</body>
</html>




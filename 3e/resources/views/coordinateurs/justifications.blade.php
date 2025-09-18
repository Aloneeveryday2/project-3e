@extends('layouts.app')

@section('title', 'Justifications d\'Absences')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Justifications d'Absences</h1>
                    <p class="text-sm text-gray-600">Niveau: {{ $coordinateur->niveau->nom ?? 'Non défini' }}</p>
                </div>
                <a href="{{ route('coordinateur.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">En Attente</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $statistiques['en_attente'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Acceptées</p>
                        <p class="text-2xl font-bold text-green-600">{{ $statistiques['acceptees'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Refusées</p>
                        <p class="text-2xl font-bold text-red-600">{{ $statistiques['refusees'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total</p>
                        <p class="text-2xl font-bold text-gray-600">{{ $statistiques['total'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" action="{{ route('coordinateur.justifications') }}" class="flex flex-wrap gap-4 items-end">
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
                
                <div class="min-w-40">
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select name="statut" id="statut" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="acceptee" {{ request('statut') == 'acceptee' ? 'selected' : '' }}>Acceptée</option>
                        <option value="refusee" {{ request('statut') == 'refusee' ? 'selected' : '' }}>Refusée</option>
                    </select>
                </div>
                
                <div class="min-w-40">
                    <label for="date_debut" class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                    <input type="date" name="date_debut" id="date_debut" value="{{ request('date_debut') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="min-w-40">
                    <label for="date_fin" class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                    <input type="date" name="date_fin" id="date_fin" value="{{ request('date_fin') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="flex space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filtrer
                    </button>
                    <a href="{{ route('coordinateur.justifications') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- Liste des justifications -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Demandes de Justification</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($justifications as $justification)
                    <div class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-4">
                                <!-- Photo étudiant -->
                                <div class="flex-shrink-0">
                                    @if($justification->presence->etudiant->user->photo)
                                        <img class="h-12 w-12 rounded-full object-cover" src="{{ Storage::url($justification->presence->etudiant->user->photo) }}" alt="{{ $justification->presence->etudiant->user->prenom }} {{ $justification->presence->etudiant->user->nom }}">
                                    @else
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                            <span class="text-white font-medium">
                                                {{ substr($justification->presence->etudiant->user->prenom, 0, 1) }}{{ substr($justification->presence->etudiant->user->nom, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Informations -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <h4 class="text-lg font-medium text-gray-900">
                                            {{ $justification->presence->etudiant->user->prenom }} {{ $justification->presence->etudiant->user->nom }}
                                        </h4>
                                        @php
                                            $statutClass = match($justification->statut) {
                                                'en_attente' => 'bg-yellow-100 text-yellow-800',
                                                'acceptee' => 'bg-green-100 text-green-800',
                                                'refusee' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            $statutText = match($justification->statut) {
                                                'en_attente' => 'En attente',
                                                'acceptee' => 'Acceptée',
                                                'refusee' => 'Refusée',
                                                default => 'Inconnu'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutClass }}">
                                            {{ $statutText }}
                                        </span>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                        <div>
                                            <p class="text-sm text-gray-600"><strong>Classe:</strong> {{ $justification->presence->etudiant->classe->nom ?? 'Non définie' }}</p>
                                            <p class="text-sm text-gray-600"><strong>Module:</strong> {{ $justification->presence->seance->module->nom ?? 'Non défini' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600"><strong>Date séance:</strong> {{ $justification->presence->seance->date_seance ? \Carbon\Carbon::parse($justification->presence->seance->date_seance)->format('d/m/Y') : 'Non définie' }}</p>
                                            <p class="text-sm text-gray-600"><strong>Heure:</strong> {{ $justification->presence->seance->heure_debut ?? 'Non définie' }} - {{ $justification->presence->seance->heure_fin ?? 'Non définie' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <p class="text-sm font-medium text-gray-700 mb-1">Motif:</p>
                                        <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $justification->motif }}</p>
                                    </div>
                                    
                                    @if($justification->piece_jointe)
                                        <div class="mb-3">
                                            <p class="text-sm font-medium text-gray-700 mb-1">Pièce jointe:</p>
                                            <a href="{{ Storage::url($justification->piece_jointe) }}" target="_blank" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                                </svg>
                                                Voir le document
                                            </a>
                                        </div>
                                    @endif
                                    
                                    @if($justification->commentaire_coordinateur)
                                        <div class="mb-3">
                                            <p class="text-sm font-medium text-gray-700 mb-1">Commentaire du coordinateur:</p>
                                            <p class="text-sm text-gray-600 bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400">{{ $justification->commentaire_coordinateur }}</p>
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-xs text-gray-500 space-x-4">
                                        <span>Demandé le {{ $justification->created_at->format('d/m/Y à H:i') }}</span>
                                        @if($justification->updated_at != $justification->created_at)
                                            <span>Modifié le {{ $justification->updated_at->format('d/m/Y à H:i') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            @if($justification->statut === 'en_attente')
                                <div class="flex-shrink-0 ml-4">
                                    <div class="flex space-x-2">
                                        <button onclick="ouvrirModalTraitement({{ $justification->justification_id }}, 'accepter')" class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Accepter
                                        </button>
                                        <button onclick="ouvrirModalTraitement({{ $justification->justification_id }}, 'refuser')" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 active:bg-red-600 disabled:opacity-25 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Refuser
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune justification trouvée</h3>
                        <p class="text-gray-500">Il n'y a aucune demande de justification correspondant à vos critères.</p>
                    </div>
                @endforelse
            </div>
            
            @if($justifications->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $justifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de traitement -->
<div id="modalTraitement" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitre">Traiter la justification</h3>
                <button onclick="fermerModalTraitement()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="formTraitement" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-2">Commentaire (optionnel)</label>
                    <textarea name="commentaire" id="commentaire" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Ajoutez un commentaire..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="fermerModalTraitement()" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                        Annuler
                    </button>
                    <button type="submit" id="btnConfirmer" class="px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring active:opacity-75 disabled:opacity-25 transition">
                        Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let justificationId = null;
let action = null;

function ouvrirModalTraitement(id, actionType) {
    justificationId = id;
    action = actionType;
    
    const modal = document.getElementById('modalTraitement');
    const titre = document.getElementById('modalTitre');
    const form = document.getElementById('formTraitement');
    const btnConfirmer = document.getElementById('btnConfirmer');
    
    if (action === 'accepter') {
        titre.textContent = 'Accepter la justification';
        btnConfirmer.textContent = 'Accepter';
        btnConfirmer.className = 'px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition';
    } else {
        titre.textContent = 'Refuser la justification';
        btnConfirmer.textContent = 'Refuser';
        btnConfirmer.className = 'px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 active:bg-red-600 disabled:opacity-25 transition';
    }
    
    form.action = `{{ route('coordinateur.justifications.traiter', '') }}/${id}?action=${action}`;
    modal.classList.remove('hidden');
}

function fermerModalTraitement() {
    const modal = document.getElementById('modalTraitement');
    modal.classList.add('hidden');
    document.getElementById('commentaire').value = '';
    justificationId = null;
    action = null;
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('modalTraitement').addEventListener('click', function(e) {
    if (e.target === this) {
        fermerModalTraitement();
    }
});

// Validation des dates
document.getElementById('date_debut').addEventListener('change', function() {
    const dateDebut = new Date(this.value);
    const dateFin = new Date(document.getElementById('date_fin').value);
    
    if (dateDebut > dateFin) {
        document.getElementById('date_fin').value = this.value;
    }
});

document.getElementById('date_fin').addEventListener('change', function() {
    const dateDebut = new Date(document.getElementById('date_debut').value);
    const dateFin = new Date(this.value);
    
    if (dateFin < dateDebut) {
        document.getElementById('date_debut').value = this.value;
    }
});
</script>
@endpush
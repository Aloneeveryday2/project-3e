@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                    <p class="text-sm text-gray-600">Niveau: {{ $coordinateur->niveau->nom ?? 'Non défini' }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="marquerToutesLues()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Marquer toutes comme lues
                    </button>
                    <a href="{{ route('coordinateur.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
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
        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2zM4 7h12V5H4v2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $statistiques['total'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Non lues</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $statistiques['non_lues'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Étudiants Droppés</p>
                        <p class="text-2xl font-bold text-red-600">{{ $statistiques['etudiants_droppes'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Aujourd'hui</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $statistiques['aujourdhui'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" action="{{ route('coordinateur.notifications') }}" class="flex flex-wrap gap-4 items-end">
                <div class="min-w-48">
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type de notification</label>
                    <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les types</option>
                        <option value="etudiant_droppe" {{ request('type') == 'etudiant_droppe' ? 'selected' : '' }}>Étudiant droppé</option>
                        <option value="absence_excessive" {{ request('type') == 'absence_excessive' ? 'selected' : '' }}>Absence excessive</option>
                        <option value="justification_absence" {{ request('type') == 'justification_absence' ? 'selected' : '' }}>Justification d'absence</option>
                        <option value="alerte_presence" {{ request('type') == 'alerte_presence' ? 'selected' : '' }}>Alerte présence</option>
                    </select>
                </div>
                
                <div class="min-w-40">
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select name="statut" id="statut" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les statuts</option>
                        <option value="non_lue" {{ request('statut') == 'non_lue' ? 'selected' : '' }}>Non lue</option>
                        <option value="lue" {{ request('statut') == 'lue' ? 'selected' : '' }}>Lue</option>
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
                    <a href="{{ route('coordinateur.notifications') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- Liste des notifications -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($notifications as $notification)
                    <div class="p-6 hover:bg-gray-50 transition-colors {{ $notification->lue ? '' : 'bg-blue-50 border-l-4 border-l-blue-400' }}" data-notification-id="{{ $notification->notification_id }}">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-4 flex-1">
                                <!-- Icône du type de notification -->
                                <div class="flex-shrink-0">
                                    @php
                                        $iconClass = match($notification->typeNotification->nom ?? '') {
                                            'etudiant_droppe' => 'bg-red-100 text-red-600',
                                            'absence_excessive' => 'bg-orange-100 text-orange-600',
                                            'justification_absence' => 'bg-yellow-100 text-yellow-600',
                                            'alerte_presence' => 'bg-blue-100 text-blue-600',
                                            default => 'bg-gray-100 text-gray-600'
                                        };
                                        $icon = match($notification->typeNotification->nom ?? '') {
                                            'etudiant_droppe' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z',
                                            'absence_excessive' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                            'justification_absence' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                                            'alerte_presence' => 'M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2zM4 7h12V5H4v2z',
                                            default => 'M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2zM4 7h12V5H4v2z'
                                        };
                                    @endphp
                                    <div class="p-3 {{ $iconClass }} rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
                                        </svg>
                                    </div>
                                </div>
                                
                                <!-- Contenu de la notification -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <h4 class="text-lg font-medium text-gray-900">{{ $notification->titre }}</h4>
                                        @if(!$notification->lue)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Nouveau
                                            </span>
                                        @endif
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $notification->typeNotification->nom ?? 'Général' }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-gray-600 mb-3">{{ $notification->message }}</p>
                                    
                                    @if($notification->etudiant)
                                        <div class="flex items-center space-x-3 mb-3 p-3 bg-gray-50 rounded-lg">
                                            @if($notification->etudiant->user->photo)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($notification->etudiant->user->photo) }}" alt="{{ $notification->etudiant->user->prenom }} {{ $notification->etudiant->user->nom }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                                    <span class="text-white font-medium text-sm">
                                                        {{ substr($notification->etudiant->user->prenom, 0, 1) }}{{ substr($notification->etudiant->user->nom, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $notification->etudiant->user->prenom }} {{ $notification->etudiant->user->nom }}</p>
                                                <p class="text-xs text-gray-500">{{ $notification->etudiant->classe->nom ?? 'Classe non définie' }} - {{ $notification->etudiant->matricule }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <span>{{ $notification->created_at->diffForHumans() }}</span>
                                        <span>{{ $notification->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="flex-shrink-0 ml-4">
                                <div class="flex items-center space-x-2">
                                    @if(!$notification->lue)
                                        <button onclick="marquerCommeLue({{ $notification->notification_id }})" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Marquer comme lue
                                        </button>
                                    @endif
                                    
                                    @if($notification->etudiant)
                                        <a href="{{ route('coordinateur.etudiants') }}?etudiant_id={{ $notification->etudiant->etudiant_id }}" class="inline-flex items-center px-3 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring focus:ring-gray-200 active:bg-gray-100 disabled:opacity-25 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            Voir étudiant
                                        </a>
                                    @endif
                                    
                                    <button onclick="supprimerNotification({{ $notification->notification_id }})" class="inline-flex items-center px-3 py-2 bg-red-100 border border-red-200 rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest hover:bg-red-50 focus:outline-none focus:border-red-300 focus:ring focus:ring-red-200 active:bg-red-100 disabled:opacity-25 transition">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zM4 15h8v-2H4v2zM4 11h10V9H4v2zM4 7h12V5H4v2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune notification</h3>
                        <p class="text-gray-500">Il n'y a aucune notification correspondant à vos critères.</p>
                    </div>
                @endforelse
            </div>
            
            @if($notifications->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function marquerCommeLue(notificationId) {
    fetch(`{{ route('coordinateur.notifications.marquer-lue', '') }}/${notificationId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.classList.remove('bg-blue-50', 'border-l-4', 'border-l-blue-400');
                const boutonMarquer = notificationElement.querySelector('button[onclick*="marquerCommeLue"]');
                if (boutonMarquer) {
                    boutonMarquer.remove();
                }
                const badgeNouveau = notificationElement.querySelector('.bg-blue-100.text-blue-800');
                if (badgeNouveau) {
                    badgeNouveau.remove();
                }
            }
            
            // Mettre à jour le compteur
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la mise à jour de la notification');
    });
}

function marquerToutesLues() {
    if (!confirm('Êtes-vous sûr de vouloir marquer toutes les notifications comme lues ?')) {
        return;
    }
    
    fetch('{{ route("coordinateur.notifications.marquer-toutes-lues") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la mise à jour des notifications');
    });
}

function supprimerNotification(notificationId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
        return;
    }
    
    fetch(`{{ route('coordinateur.notifications.supprimer', '') }}/${notificationId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.remove();
            }
            
            // Mettre à jour le compteur
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression de la notification');
    });
}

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

// Auto-refresh des notifications toutes les 30 secondes
setInterval(function() {
    // Vérifier s'il y a de nouvelles notifications
    fetch('{{ route("coordinateur.notifications.count") }}')
    .then(response => response.json())
    .then(data => {
        const currentCount = parseInt(document.querySelector('.text-orange-600').textContent);
        if (data.count > currentCount) {
            // Il y a de nouvelles notifications, recharger la page
            location.reload();
        }
    })
    .catch(error => console.error('Erreur lors de la vérification des notifications:', error));
}, 30000);
</script>
@endpush
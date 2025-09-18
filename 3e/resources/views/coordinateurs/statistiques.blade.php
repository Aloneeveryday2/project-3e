@extends('layouts.app')

@section('title', 'Statistiques et Taux de Présence')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Statistiques et Taux de Présence</h1>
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
        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" action="{{ route('coordinateur.statistiques') }}" class="flex flex-wrap gap-4 items-end">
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
                
                <div class="min-w-40">
                    <label for="date_debut" class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                    <input type="date" name="date_debut" id="date_debut" value="{{ request('date_debut', now()->startOfMonth()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="min-w-40">
                    <label for="date_fin" class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                    <input type="date" name="date_fin" id="date_fin" value="{{ request('date_fin', now()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="flex space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Générer Statistiques
                    </button>
                    <button type="button" onclick="exporterDonnees()" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Exporter Excel
                    </button>
                </div>
            </form>
        </div>

        <!-- Statistiques globales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Étudiants</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $statistiquesGlobales['total_etudiants'] }}</p>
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
                        <p class="text-sm font-medium text-gray-600">Taux Présence Moyen</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($statistiquesGlobales['taux_presence_moyen'], 1) }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Séances</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $statistiquesGlobales['total_seances'] }}</p>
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
                        <p class="text-sm font-medium text-gray-600">Étudiants en Danger</p>
                        <p class="text-2xl font-bold text-red-600">{{ $statistiquesGlobales['etudiants_en_danger'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Statistiques par étudiant -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Taux de Présence par Étudiant</h3>
                </div>
                <div class="p-6">
                    @if($statistiquesEtudiants->count() > 0)
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @foreach($statistiquesEtudiants as $stat)
                                @php
                                    $couleur = $stat->taux_presence >= 80 ? 'green' : ($stat->taux_presence >= 60 ? 'yellow' : 'red');
                                @endphp
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            @if($stat->etudiant->user->photo)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($stat->etudiant->user->photo) }}" alt="{{ $stat->etudiant->user->prenom }} {{ $stat->etudiant->user->nom }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                                    <span class="text-white font-medium text-sm">
                                                        {{ substr($stat->etudiant->user->prenom, 0, 1) }}{{ substr($stat->etudiant->user->nom, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $stat->etudiant->user->prenom }} {{ $stat->etudiant->user->nom }}</p>
                                            <p class="text-xs text-gray-500">{{ $stat->etudiant->classe->nom ?? 'Classe non définie' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-{{ $couleur }}-600">{{ number_format($stat->taux_presence, 1) }}%</p>
                                            <p class="text-xs text-gray-500">{{ $stat->total_presences }}/{{ $stat->total_seances }}</p>
                                        </div>
                                        <div class="w-20 bg-gray-200 rounded-full h-2">
                                            <div class="bg-{{ $couleur }}-500 h-2 rounded-full" style="width: {{ $stat->taux_presence }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="text-gray-500">Aucune donnée disponible</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistiques par module -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Taux de Présence par Module</h3>
                </div>
                <div class="p-6">
                    @if($statistiquesModules->count() > 0)
                        <div class="space-y-4">
                            @foreach($statistiquesModules as $stat)
                                @php
                                    $couleur = $stat->taux_presence >= 80 ? 'green' : ($stat->taux_presence >= 60 ? 'yellow' : 'red');
                                @endphp
                                <div class="p-4 border border-gray-200 rounded-lg">
                                    <div class="flex justify-between items-center mb-2">
                                        <h4 class="font-medium text-gray-900">{{ $stat->module->nom }}</h4>
                                        <span class="text-sm font-medium text-{{ $couleur }}-600">{{ number_format($stat->taux_presence, 1) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                                        <div class="bg-{{ $couleur }}-500 h-2 rounded-full" style="width: {{ $stat->taux_presence }}%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-500">
                                        <span>{{ $stat->total_presences }} présences</span>
                                        <span>{{ $stat->total_seances }} séances</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <p class="text-gray-500">Aucune donnée disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistiques par classe -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Taux de Présence par Classe</h3>
                </div>
                <div class="p-6">
                    @if($statistiquesClasses->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($statistiquesClasses as $stat)
                                @php
                                    $couleur = $stat->taux_presence >= 80 ? 'green' : ($stat->taux_presence >= 60 ? 'yellow' : 'red');
                                @endphp
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-center mb-3">
                                        <h4 class="font-medium text-gray-900">{{ $stat->classe->nom }}</h4>
                                        <span class="text-lg font-bold text-{{ $couleur }}-600">{{ number_format($stat->taux_presence, 1) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                                        <div class="bg-{{ $couleur }}-500 h-3 rounded-full" style="width: {{ $stat->taux_presence }}%"></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-500">Étudiants</p>
                                            <p class="font-medium">{{ $stat->nombre_etudiants }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500">Séances</p>
                                            <p class="font-medium">{{ $stat->total_seances }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <div class="flex justify-between text-xs text-gray-500">
                                            <span>Présences: {{ $stat->total_presences }}</span>
                                            <span>Absences: {{ $stat->total_absences }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <p class="text-gray-500">Aucune donnée disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function exporterDonnees() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'excel');
    
    const url = `{{ route('coordinateur.statistiques') }}?${params.toString()}`;
    
    // Créer un lien temporaire pour télécharger
    const link = document.createElement('a');
    link.href = url;
    link.download = `statistiques_presences_${new Date().toISOString().split('T')[0]}.xlsx`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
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
</script>
@endpush
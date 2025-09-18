<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $parent->nom }} {{ $parent->prenom }} - Profil Parent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.parent.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fas fa-arrow-left text-lg"></i>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Profil Parent</h1>
                            <p class="text-sm text-gray-600">{{ $parent->nom }} {{ $parent->prenom }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm text-gray-500">Administration</span>
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Actions rapides -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-medium">
                            ID: {{ $parent->parent_id }}
                        </span>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Actif
                        </span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('admin.parent.edit', $parent->parent_id) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>
                            Modifier
                        </a>
                        <a href="{{ route('admin.parent.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-list mr-2"></i>
                            Liste des parents
                        </a>
                    </div>
                </div>

                <!-- Profil principal -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Informations personnelles -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h2 class="text-lg font-semibold text-gray-900">Informations personnelles</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Nom</label>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-user text-gray-400"></i>
                                            <span class="text-lg font-medium text-gray-900">{{ $parent->nom }}</span>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Prénom</label>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-user text-gray-400"></i>
                                            <span class="text-lg font-medium text-gray-900">{{ $parent->prenom }}</span>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                            <a href="mailto:{{ $parent->email }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                {{ $parent->email }}
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Téléphone</label>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-phone text-gray-400"></i>
                                            @if($parent->telephone)
                                                <a href="tel:{{ $parent->telephone }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                    {{ $parent->telephone }}
                                                </a>
                                            @else
                                                <span class="text-gray-500 italic">Non renseigné</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                @if($parent->adresse)
                                    <div class="mt-6">
                                        <label class="block text-sm font-medium text-gray-500 mb-2">Adresse</label>
                                        <div class="flex items-start space-x-2">
                                            <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                                            <div class="bg-gray-50 rounded-lg p-3 flex-1">
                                                <p class="text-gray-900 whitespace-pre-line">{{ $parent->adresse }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="space-y-6">
                        <!-- Résumé -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                <i class="fas fa-chart-pie mr-2 text-blue-600"></i>
                                Résumé
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Étudiants</span>
                                    <span class="text-2xl font-bold text-blue-600">{{ $parent->etudiants ? $parent->etudiants->count() : 0 }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Statut</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Actif</span>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du compte -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                <i class="fas fa-info-circle mr-2 text-green-600"></i>
                                Informations du compte
                            </h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm text-gray-500">Date de création</span>
                                    <p class="font-medium">{{ $parent->created_at ? $parent->created_at->format('d/m/Y à H:i') : 'N/A' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Dernière modification</span>
                                    <p class="font-medium">{{ $parent->updated_at ? $parent->updated_at->format('d/m/Y à H:i') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions rapides -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                <i class="fas fa-bolt mr-2 text-yellow-600"></i>
                                Actions rapides
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('admin.parent.edit', $parent->parent_id) }}" 
                                   class="flex items-center w-full px-3 py-2 text-left text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <i class="fas fa-edit mr-3"></i>
                                    Modifier le profil
                                </a>
                                <a href="mailto:{{ $parent->email }}" 
                                   class="flex items-center w-full px-3 py-2 text-left text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                    <i class="fas fa-envelope mr-3"></i>
                                    Envoyer un email
                                </a>
                                @if($parent->telephone)
                                    <a href="tel:{{ $parent->telephone }}" 
                                       class="flex items-center w-full px-3 py-2 text-left text-purple-600 hover:bg-purple-50 rounded-lg transition-colors">
                                        <i class="fas fa-phone mr-3"></i>
                                        Appeler
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Étudiants associés -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">
                                <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                                Étudiants associés
                                @if($parent->etudiants && $parent->etudiants->count() > 0)
                                    <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                        {{ $parent->etudiants->count() }}
                                    </span>
                                @endif
                            </h2>
                            @if($parent->etudiants && $parent->etudiants->count() > 0)
                                <button class="text-sm text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-plus mr-1"></i>
                                    Ajouter un étudiant
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-6">
                        @if($parent->etudiants && $parent->etudiants->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($parent->etudiants as $etudiant)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center space-x-3 mb-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                                                <span class="text-white font-semibold text-lg">
                                                    {{ substr($etudiant->user->prenom ?? 'E', 0, 1) }}{{ substr($etudiant->user->nom ?? 'T', 0, 1) }}
                                                </span>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="font-semibold text-gray-900">{{ $etudiant->user->nom ?? 'N/A' }} {{ $etudiant->user->prenom ?? 'N/A' }}</h3>
                                                <p class="text-sm text-gray-600">{{ $etudiant->user->email ?? 'Email non disponible' }}</p>
                                                <p class="text-xs text-blue-600">Matricule: {{ $etudiant->matricule }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="space-y-2 text-sm">
                                            @if($etudiant->classe)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-school mr-2"></i>
                                                    <span>{{ $etudiant->classe->nom ?? 'Classe non assignée' }}</span>
                                                </div>
                                            @endif
                                            @if($etudiant->user && $etudiant->user->telephone)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-phone mr-2"></i>
                                                    <span>{{ $etudiant->user->telephone }}</span>
                                                </div>
                                            @endif
                                            @if($etudiant->user && $etudiant->user->adresse)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                                    <span>{{ $etudiant->user->adresse }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="mt-4 flex items-center justify-between">
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                                Actif
                                            </span>
                                            <div class="flex items-center space-x-2">
                                                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="#" class="text-gray-600 hover:text-gray-800 text-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-graduation-cap text-gray-400 text-3xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun étudiant associé</h3>
                                <p class="text-gray-600 mb-6">Ce parent n'a pas encore d'étudiants associés à son compte.</p>
                                <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Associer un étudiant
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Historique des activités (placeholder) -->
                <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-history mr-2 text-purple-600"></i>
                            Activités récentes
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-clock text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-600">Aucune activité récente à afficher</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Fonctionnalités interactives
        document.addEventListener('DOMContentLoaded', function() {
            // Animation au survol des cartes d'étudiants
            const studentCards = document.querySelectorAll('.border.border-gray-200.rounded-lg');
            studentCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
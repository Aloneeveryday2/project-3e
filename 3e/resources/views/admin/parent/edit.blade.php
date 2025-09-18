<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier {{ $parent->nom }} {{ $parent->prenom }} - Administration</title>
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
                            <h1 class="text-2xl font-bold text-gray-900">Modifier le Parent</h1>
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
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Alerts -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                        </div>
                        <ul class="text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <p class="text-sm text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Informations du Parent</h2>
                                <p class="text-sm text-gray-600 mt-1">Modifiez les informations du parent</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                    ID: {{ $parent->parent_id }}
                                </span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                    Actif
                                </span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.parent.update', $parent->parent_id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nom -->
                            <div>
                                <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nom <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" 
                                           id="nom" 
                                           name="nom" 
                                           value="{{ old('nom', $parent->nom) }}"
                                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('nom') border-red-300 @enderror"
                                           placeholder="Entrez le nom"
                                           required>
                                </div>
                                @error('nom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Prénom -->
                            <div>
                                <label for="prenom" class="block text-sm font-medium text-gray-700 mb-2">
                                    Prénom <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" 
                                           id="prenom" 
                                           name="prenom" 
                                           value="{{ old('prenom', $parent->prenom) }}"
                                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('prenom') border-red-300 @enderror"
                                           placeholder="Entrez le prénom"
                                           required>
                                </div>
                                @error('prenom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $parent->email) }}"
                                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-300 @enderror"
                                           placeholder="parent@exemple.com"
                                           required>
                                </div>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Téléphone -->
                            <div>
                                <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Téléphone
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="tel" 
                                           id="telephone" 
                                           name="telephone" 
                                           value="{{ old('telephone', $parent->telephone) }}"
                                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('telephone') border-red-300 @enderror"
                                           placeholder="+33 1 23 45 67 89">
                                </div>
                                @error('telephone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="mt-6">
                            <label for="adresse" class="block text-sm font-medium text-gray-700 mb-2">
                                Adresse
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                                <textarea id="adresse" 
                                          name="adresse" 
                                          rows="3"
                                          class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('adresse') border-red-300 @enderror"
                                          placeholder="Entrez l'adresse complète">{{ old('adresse', $parent->adresse) }}</textarea>
                            </div>
                            @error('adresse')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mot de passe (optionnel) -->
                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <h3 class="text-sm font-medium text-yellow-800 mb-3">
                                <i class="fas fa-lock mr-2"></i>
                                Changer le mot de passe (optionnel)
                            </h3>
                            <p class="text-xs text-yellow-700 mb-4">Laissez vide pour conserver le mot de passe actuel</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Nouveau mot de passe -->
                                <div>
                                    <label for="mot_de_passe" class="block text-sm font-medium text-gray-700 mb-2">
                                        Nouveau mot de passe
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input type="password" 
                                               id="mot_de_passe" 
                                               name="mot_de_passe"
                                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('mot_de_passe') border-red-300 @enderror"
                                               placeholder="••••••••">
                                    </div>
                                    @error('mot_de_passe')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Confirmation mot de passe -->
                                <div>
                                    <label for="mot_de_passe_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                        Confirmer le nouveau mot de passe
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input type="password" 
                                               id="mot_de_passe_confirmation" 
                                               name="mot_de_passe_confirmation"
                                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                               placeholder="••••••••">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gestion des étudiants -->
                        <div class="mt-6 p-6 bg-blue-50 border border-blue-200 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">
                                <i class="fas fa-users mr-2"></i>
                                Associer des étudiants
                            </h3>
                            <p class="text-sm text-blue-700 mb-4">
                                Sélectionnez les étudiants à associer à ce parent. Un parent peut avoir plusieurs enfants.
                            </p>
                            
                            @if($etudiants && $etudiants->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($etudiants as $etudiant)
                                        <label class="flex items-center p-3 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                            <input type="checkbox" 
                                                   name="etudiants[]" 
                                                   value="{{ $etudiant->etudiant_id }}"
                                                   {{ $parent->etudiants->contains('etudiant_id', $etudiant->etudiant_id) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <div class="ml-3 flex-1">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-user-graduate text-blue-600 text-xs"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">
                                                            {{ $etudiant->user->nom ?? $etudiant->nom }} {{ $etudiant->user->prenom ?? $etudiant->prenom }}
                                                        </p>
                                                        <p class="text-xs text-gray-600">
                                                            {{ $etudiant->user->email ?? $etudiant->email }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                
                                <div class="mt-4 p-3 bg-blue-100 rounded-lg">
                                    <p class="text-sm text-blue-800">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <span id="selected-count">{{ $parent->etudiants->count() }}</span> étudiant(s) actuellement sélectionné(s)
                                    </p>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-user-graduate text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-gray-600">Aucun étudiant disponible pour l'association</p>
                                </div>
                            @endif
                            
                            @error('etudiants')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('admin.parent.show', $parent->parent_id) }}" 
                                   class="px-4 py-2 text-blue-600 hover:text-blue-800 transition-colors">
                                    <i class="fas fa-eye mr-2"></i>
                                    Voir le profil
                                </a>
                                <a href="{{ route('admin.parent.index') }}" 
                                   class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                                    <i class="fas fa-list mr-2"></i>
                                    Liste des parents
                                </a>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('admin.parent.index') }}" 
                                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler
                                </a>
                                <button type="submit" 
                                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-save mr-2"></i>
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Informations supplémentaires -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Étudiants associés -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                            Étudiants associés
                        </h3>
                        @if($parent->etudiants && $parent->etudiants->count() > 0)
                            <div class="space-y-3">
                                @foreach($parent->etudiants as $etudiant)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user-graduate text-blue-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenom }}</p>
                                                <p class="text-sm text-gray-600">{{ $etudiant->email }}</p>
                                            </div>
                                        </div>
                                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">
                                            Voir profil
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">Aucun étudiant associé</p>
                        @endif
                    </div>

                    <!-- Statistiques -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-chart-bar mr-2 text-green-600"></i>
                            Informations du compte
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Date de création</span>
                                <span class="font-medium">{{ $parent->created_at ? $parent->created_at->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Dernière modification</span>
                                <span class="font-medium">{{ $parent->updated_at ? $parent->updated_at->format('d/m/Y à H:i') : 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Nombre d'étudiants</span>
                                <span class="font-medium">{{ $parent->etudiants ? $parent->etudiants->count() : 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Validation en temps réel des mots de passe
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('mot_de_passe');
            const confirmPasswordField = document.getElementById('mot_de_passe_confirmation');
            
            function validatePasswords() {
                if (confirmPasswordField.value && passwordField.value !== confirmPasswordField.value) {
                    confirmPasswordField.setCustomValidity('Les mots de passe ne correspondent pas');
                } else {
                    confirmPasswordField.setCustomValidity('');
                }
            }
            
            passwordField.addEventListener('input', validatePasswords);
            confirmPasswordField.addEventListener('input', validatePasswords);
            
            // Gestion du compteur d'étudiants sélectionnés
            const checkboxes = document.querySelectorAll('input[name="etudiants[]"]');
            const selectedCountElement = document.getElementById('selected-count');
            
            function updateSelectedCount() {
                const selectedCount = document.querySelectorAll('input[name="etudiants[]"]:checked').length;
                if (selectedCountElement) {
                    selectedCountElement.textContent = selectedCount;
                }
            }
            
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });
        });
    </script>
</body>
</html>
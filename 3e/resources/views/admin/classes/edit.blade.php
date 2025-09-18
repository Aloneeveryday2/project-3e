<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la Classe - IFRAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold text-gray-900">IFRAN Admin</h1>
                    </div>
                    <div class="ml-10">
                        <nav class="flex space-x-8">
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-tachometer-alt mr-2"></i>Tableau de bord
                            </a>
                            <a href="{{ route('admin.etudiants.index') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-user-graduate mr-2"></i>Étudiants
                            </a>
                            <a href="{{ route('admin.classes.index') }}" class="text-blue-600 border-b-2 border-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-chalkboard mr-2"></i>Classes
                            </a>
                            <a href="{{ route('admin.professeurs.index') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Professeurs
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Modifier la Classe</h1>
                    <p class="mt-2 text-gray-600">Modifiez les informations de la classe {{ $classe->nom }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.classes.show', $classe) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        Voir
                    </a>
                    <a href="{{ route('admin.classes.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages de succès/erreur -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Formulaire -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.classes.update', $classe) }}" method="POST" class="p-8">
                @csrf
                @method('PUT')

                <!-- Informations de base -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations de base</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom de la classe *</label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom', $classe->nom) }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Ex: 3ème A">
                            @error('nom')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="niveau" class="block text-sm font-medium text-gray-700 mb-2">Niveau *</label>
                            <select name="niveau" id="niveau" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Sélectionner un niveau</option>
                                <option value="6ème" {{ old('niveau', $classe->niveau) == '6ème' ? 'selected' : '' }}>6ème</option>
                                <option value="5ème" {{ old('niveau', $classe->niveau) == '5ème' ? 'selected' : '' }}>5ème</option>
                                <option value="4ème" {{ old('niveau', $classe->niveau) == '4ème' ? 'selected' : '' }}>4ème</option>
                                <option value="3ème" {{ old('niveau', $classe->niveau) == '3ème' ? 'selected' : '' }}>3ème</option>
                                <option value="2nde" {{ old('niveau', $classe->niveau) == '2nde' ? 'selected' : '' }}>2nde</option>
                                <option value="1ère" {{ old('niveau', $classe->niveau) == '1ère' ? 'selected' : '' }}>1ère</option>
                                <option value="Terminale" {{ old('niveau', $classe->niveau) == 'Terminale' ? 'selected' : '' }}>Terminale</option>
                            </select>
                            @error('niveau')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="annee" class="block text-sm font-medium text-gray-700 mb-2">Année scolaire *</label>
                            <input type="text" name="annee" id="annee" value="{{ old('annee', $classe->annee) }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Ex: 2024-2025">
                            @error('annee')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="coordinateur_id" class="block text-sm font-medium text-gray-700 mb-2">Coordinateur *</label>
                            <select name="coordinateur_id" id="coordinateur_id" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Sélectionner un coordinateur</option>
                                @foreach($coordinateurs as $coordinateur)
                                    <option value="{{ $coordinateur->coordinateur_id }}" {{ old('coordinateur_id', $classe->coordinateur_id) == $coordinateur->coordinateur_id ? 'selected' : '' }}>
                                        {{ $coordinateur->user->nom ?? 'Nom' }} {{ $coordinateur->user->prenom ?? 'Prénom' }} - {{ $coordinateur->user->email ?? 'Email' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('coordinateur_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informations sur la classe -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations sur la classe</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-users text-blue-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-blue-900">Étudiants inscrits</p>
                                    <p class="text-2xl font-bold text-blue-600">{{ $classe->etudiants->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-green-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-green-900">Créée le</p>
                                    <p class="text-sm font-bold text-green-600">{{ $classe->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-edit text-yellow-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-yellow-900">Dernière modification</p>
                                    <p class="text-sm font-bold text-yellow-600">{{ $classe->updated_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Avertissement -->
                <div class="mb-6">
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-amber-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="text-sm font-medium text-amber-900 mb-1">Attention</h4>
                                <p class="text-sm text-amber-800">
                                    La modification du coordinateur peut affecter la gestion de l'emploi du temps et des présences de cette classe.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.classes.show', $classe) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Animation d'entrée -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée pour le formulaire
            const form = document.querySelector('form');
            form.style.opacity = '0';
            form.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                form.style.transition = 'all 0.5s ease-out';
                form.style.opacity = '1';
                form.style.transform = 'translateY(0)';
            }, 100);

            // Validation en temps réel
            const inputs = document.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('border-red-300');
                        this.classList.remove('border-gray-300');
                    } else {
                        this.classList.remove('border-red-300');
                        this.classList.add('border-gray-300');
                    }
                });
            });
        });
    </script>
</body>
</html>
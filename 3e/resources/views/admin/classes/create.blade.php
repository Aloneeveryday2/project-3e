<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une Classe - IFRAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->


    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Créer une Nouvelle Classe</h1>
                    <p class="mt-2 text-gray-600">Ajoutez une nouvelle classe au système</p>
                </div>
                <a href="{{ route('admin.classes.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.classes.store') }}" method="POST" class="p-8">
                @csrf

                <!-- Informations de base -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations de base</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom de la classe *</label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required 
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
                                <option value="Bachelor 1" {{ old('niveau') == 'Bachelor 1' ? 'selected' : '' }}>Bachelor 1</option>
                                <option value="Bachelor 2" {{ old('niveau') == 'Bachelor 2' ? 'selected' : '' }}>Bachelor 2</option>
                                <option value="Bachelor 3" {{ old('niveau') == 'Bachelor 3' ? 'selected' : '' }}>Bachelor 3</option>
                            </select>
                            @error('niveau')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="annee" class="block text-sm font-medium text-gray-700 mb-2">Année scolaire *</label>
                            <input type="text" name="annee" id="annee" value="{{ old('annee', date('Y') . '-' . (date('Y') + 1)) }}" required 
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
                                    <option value="{{ $coordinateur->coordinateur_id }}" {{ old('coordinateur_id') == $coordinateur->coordinateur_id ? 'selected' : '' }}>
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

                <!-- Informations supplémentaires -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations supplémentaires</h3>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="text-sm font-medium text-blue-900 mb-1">À propos de la création de classe</h4>
                                <ul class="text-sm text-blue-800 space-y-1">
                                    <li>• Une fois créée, vous pourrez affecter des étudiants à cette classe</li>
                                    <li>• Le coordinateur pourra gérer l'emploi du temps et les présences</li>
                                    <li>• Vous pourrez modifier ces informations ultérieurement</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.classes.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Créer la classe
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
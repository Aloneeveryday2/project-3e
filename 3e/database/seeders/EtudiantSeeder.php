<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le rôle étudiant
        $roleEtudiant = Role::where('nom', 'Etudiant')->first();
        
        // Récupérer une classe (créer une classe de test si nécessaire)
        $classe = Classe::first();
        if (!$classe) {
            // Créer une classe de test si aucune n'existe
            $classe = Classe::create([
                'nom' => '1ère Année Informatique',
                'annee' => '2024-2025',
                'coordinateur_id' => 1 // Assumant qu'il y a un coordinateur avec ID 1
            ]);
        }
        
        $etudiants = [
            [
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'email' => 'jean.dupont@ifran.edu',
                'telephone' => '+33 1 23 45 67 89',
                'date_naissance' => '2000-05-15'
            ],
            [
                'nom' => 'Martin',
                'prenom' => 'Marie',
                'email' => 'marie.martin@ifran.edu',
                'telephone' => '+33 1 23 45 67 90',
                'date_naissance' => '2001-03-22'
            ],
            [
                'nom' => 'Bernard',
                'prenom' => 'Pierre',
                'email' => 'pierre.bernard@ifran.edu',
                'telephone' => '+33 1 23 45 67 91',
                'date_naissance' => '2000-11-08'
            ],
            [
                'nom' => 'Dubois',
                'prenom' => 'Sophie',
                'email' => 'sophie.dubois@ifran.edu',
                'telephone' => '+33 1 23 45 67 92',
                'date_naissance' => '2001-07-14'
            ],
            [
                'nom' => 'Moreau',
                'prenom' => 'Lucas',
                'email' => 'lucas.moreau@ifran.edu',
                'telephone' => '+33 1 23 45 67 93',
                'date_naissance' => '2000-09-30'
            ]
        ];
        
        foreach ($etudiants as $index => $etudiantData) {
            // Créer l'étudiant directement
            Etudiant::create([
                'nom' => $etudiantData['nom'],
                'prenom' => $etudiantData['prenom'],
                'email' => $etudiantData['email'],
                'mot_de_passe' => Hash::make('password123'),
                'date_naissance' => $etudiantData['date_naissance'],
                'matricule' => 'IF-00' . (50 + $index), // Génération du matricule
                'classe_id' => $classe->classe_id,
                'statut' => 'normal'
            ]);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Classe;
use App\Models\Coordinateur;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class ClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un coordinateur de test
        $coordinateur = Coordinateur::create([
            'nom' => 'Coordinateur',
            'prenom' => 'Test',
            'email' => 'coordinateur@ifran.edu',
            'mot_de_passe' => Hash::make('password123'),
            'niveau' => 'Licence'
        ]);
        
        // Créer des classes
        $classes = [
            [
                'nom' => '1ère Année Informatique',
                'annee' => '2024-2025',
                'coordinateur_id' => $coordinateur->coordinateur_id
            ],
            [
                'nom' => '2ème Année Informatique',
                'annee' => '2024-2025',
                'coordinateur_id' => $coordinateur->coordinateur_id
            ],
            [
                'nom' => '3ème Année Informatique',
                'annee' => '2024-2025',
                'coordinateur_id' => $coordinateur->coordinateur_id
            ]
        ];
        
        foreach ($classes as $classeData) {
            Classe::create($classeData);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Role;
use App\Models\Classe;
use Illuminate\Support\Facades\Hash;

class UserEtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le rôle étudiant
        $roleEtudiant = Role::where('nom', 'Etudiant')->first();
        
        // Récupérer une classe existante
        $classe = Classe::first();
        
        if (!$roleEtudiant || !$classe) {
            $this->command->error('Assurez-vous que les rôles et classes sont créés avant d\'exécuter ce seeder.');
            return;
        }

        // Créer 5 utilisateurs étudiants
        for ($i = 20; $i <= 24; $i++) {
            // Créer l'utilisateur
            $user = User::create([
                'nom' => 'Etudiant' . $i,
                'prenom' => 'Prénom' . $i,
                'email' => 'etudiant' . $i . '@ifran.edu',
                'mot_de_passe' => Hash::make('password123'),
                'telephone' => '0123456' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'adresse' => 'Adresse Etudiant ' . $i,
                'date_naissance' => '2000-01-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'matricule' => 'USR' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'role_id' => $roleEtudiant->role_id,
            ]);
            
            // Mettre à jour la classe de l'étudiant créé automatiquement
            if ($user->etudiant) {
                $user->etudiant->update(['classe_id' => $classe->classe_id]);
            }
        }

        $this->command->info('5 utilisateurs étudiants créés avec succès.');
    }
}
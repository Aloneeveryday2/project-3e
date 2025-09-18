<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\ParentModel;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Hash;

class ParentUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer ou créer le rôle Parent
        $roleParent = Role::where('nom', 'Parent')->first();
        if (!$roleParent) {
            $roleParent = Role::create([
                'nom' => 'Parent',
                'description' => 'Rôle pour les parents'
            ]);
        }

        // Créer un utilisateur parent
        $userParent = User::create([
            'nom' => 'Dupont',
            'prenom' => 'Marie',
            'email' => 'marie.dupont@parent.com',
            'mot_de_passe' => Hash::make('password123'),
            'telephone' => '0123456789',
            'adresse' => '123 Rue de la Paix',
            'date_naissance' => '1980-05-15',
            'matricule' => 'PAR001',
            'role_id' => $roleParent->role_id
        ]);

        // Récupérer le parent existant et l'associer à l'utilisateur
        $parent = ParentModel::first();
        if ($parent) {
            $parent->user_id = $userParent->user_id;
            $parent->save();
            
            // Associer un étudiant au parent s'il y en a
            $etudiant = Etudiant::first();
            if ($etudiant) {
                $parent->etudiants()->attach($etudiant->etudiant_id);
            }
        }

        echo "Utilisateur parent créé avec succès!\n";
        echo "Email: marie.dupont@parent.com\n";
        echo "Mot de passe: password123\n";
    }
}
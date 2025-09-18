<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['nom' => 'Etudiant'],
            ['nom' => 'Professeur'],
            ['nom' => 'Coordinateur'],
            ['nom' => 'Parent'],
            ['nom' => 'Admin'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}

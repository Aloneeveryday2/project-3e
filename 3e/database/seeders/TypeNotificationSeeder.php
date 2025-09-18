<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['nom' => 'Absence'],
            ['nom' => 'Retard'],
            ['nom' => 'Annulation de cours'],
            ['nom' => 'Modification d\'horaire'],
            ['nom' => 'Information générale'],
        ];

        foreach ($types as $type) {
            \App\Models\TypeNotification::create($type);
        }
    }
}

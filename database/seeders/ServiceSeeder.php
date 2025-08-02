<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- N'oublie pas cet import

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            'Expérience Passagers',
            'FBO & Accueil',
            'SOA (Supervision des Opérations Aéroportuaires)',
            'Planification & Attribution Ressources',
            'Maintenance Infrastructures & Bâtiments',
            'Maintenance Équipements',
            'Systèmes d’Information & Digitalisation',
            'Marketing',
            'Commercial & Fret',
            'Capital Humain',
            'Achats & Finances',
            'Gestion de la Sûreté',
            'Officiers de Permanence 1',
            'Officiers de Permanence 2',
            'Opérations Aérodrome & Sécurité',
        ];

        foreach ($services as $nom) {
            DB::table('services')->insert([
                'nom' => $nom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

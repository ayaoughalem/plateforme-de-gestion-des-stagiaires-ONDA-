<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('services')->insert(['name' => 'Gestion de la sûreté']);
        DB::table('services')->insert(['name' => 'Officiers de permanence']);
        DB::table('services')->insert(['name' => 'SMI/SGS']);
        DB::table('services')->insert(['name' => 'Opérations aérodrome']);
        DB::table('services')->insert(['name' => 'Expérience passagers']);
        DB::table('services')->insert(['name' => 'FBO & Accueil']);
        DB::table('services')->insert(['name' => 'SAO (Supervision des opérations aéroportuaires)']);
        DB::table('services')->insert(['name' => 'Planification & attributions ressources']);
        DB::table('services')->insert(['name' => 'Maintenance infrastructure & bâtiments']);
        DB::table('services')->insert(['name' => 'Maintenance équipements']);
        DB::table('services')->insert(['name' => 'Systèmes d'informations & digitalisation']);
        DB::table('services')->insert(['name' => 'Marketing']);
        DB::table('services')->insert(['name' => 'Commercial & Fret']);
        DB::table('services')->insert(['name' => 'Capital humain']);
        DB::table('services')->insert(['name' => 'Achats & finances']);
    }
}

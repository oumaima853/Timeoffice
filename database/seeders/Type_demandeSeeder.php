<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeDemande;

class Type_demandeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Liste de types de demandes
        $typesDemandes = [
            ['type_demande' => 'Congé'],
            ['type_demande' => 'Absence'],
        ];

        // Créez chaque type de demande dans la base de données
        foreach ($typesDemandes as $typeDemande) {
            TypeDemande::create($typeDemande);
        }
    }





    }


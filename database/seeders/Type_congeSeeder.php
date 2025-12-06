<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeConge;

class Type_congeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $typesConges = [
            [
                'nom_conge' => 'Congé annuel',
                'code_unique' => 1,
                'nbr_jours_max_annee' => 30,
                'nbr_jours_max_pris' => 15,
            ],
            [
                'nom_conge' => 'Congé maladie',
                'code_unique' => 2,
                'nbr_jours_max_annee' => 10,
                'nbr_jours_max_pris' => 10,
            ],
            [
                'nom_conge' => 'Congé maternité/paternité',
                'code_unique' => 3,
                'nbr_jours_max_annee' => 60,
                'nbr_jours_max_pris' => 60,
            ],
            [
                'nom_conge' => 'Congé spécial',
                'code_unique' => 4,
                'nbr_jours_max_annee' => 5,
                'nbr_jours_max_pris' => 5,
            ],
            [
                'nom_conge' => 'Congé sans solde',
                'code_unique' => 5,
                'nbr_jours_max_annee' => 30,
                'nbr_jours_max_pris' => 30,
            ],
        ];

        // Créer les types de congés dans la base de données
        foreach ($typesConges as $typeConge) {
            TypeConge::create($typeConge);
        }
    }







    }


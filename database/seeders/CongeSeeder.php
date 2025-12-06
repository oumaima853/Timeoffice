<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Conge;
use App\Models\TypeConge;
use App\Models\Employe;





class CongeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        $conges = [

            [
                'employe_id' => 4, 
                'type_conge_id' => 1, 
                'date_debut' => '2024-05-01',
                'date_fin' => '2024-05-05',
                'nbr_jours' => 5,
                'raison' => 'Congé annuel',
                'statut' => 'en_attente',
               
            ],

            [
                'employe_id' => 7, 
                'type_conge_id' => 5, 
                'date_debut' => '2024-06-10',
                'date_fin' => '2024-06-29',
                'nbr_jours' => 19,
                'raison' => 'Congé sans solde',
                'statut' => 'en_attente',
               
            ],

        ];

        foreach ($conges as $conge) {
            Conge::create($conge);
        }






    }
}

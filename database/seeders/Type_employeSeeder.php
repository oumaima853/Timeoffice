<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeEmploye;



class Type_employeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Liste des types d'employés à ajouter
         $types_employes = [
            ['typeEmploye' => 'Employé régulier', ],
            ['typeEmploye' => 'Employé temporaire', ],
            ['typeEmploye' => 'Employé saisonnier', ],
            ['typeEmploye' => 'Employé à temps partiel', ],
            ['typeEmploye' => 'Stagiaire', ],            
        ];

        foreach ($types_employes as $type_employe) {
            TypeEmploye::create($type_employe);
        }
    }
}

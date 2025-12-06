<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Employe;

class serviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créez une liste de services différents dans les hôpitaux
        $services = [
            ['nom_service' => 'Cardiologie', 'chef_service_id' => 1],
            ['nom_service' => 'Pédiatrie', 'chef_service_id' => 2],
            ['nom_service' => 'Chirurgie', 'chef_service_id' => 3],
            ['nom_service' => 'Oncologie', 'chef_service_id' => 4],
            ['nom_service' => 'Gynécologie', 'chef_service_id' => 5],
            ['nom_service' => 'Radiologie', 'chef_service_id' => 6],
            ['nom_service' => 'Neurologie', 'chef_service_id' => 7],
            ['nom_service' => 'Urgences', 'chef_service_id' => 8],
            ['nom_service' => 'Orthopédie', 'chef_service_id' => 9],
            ['nom_service' => 'Dermatologie', 'chef_service_id' => 10],
        ];

        // Créez chaque service dans la base de données
        foreach ($services as $service) {
            Service::create($service);
        }
    }
}

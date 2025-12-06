<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Poste;
use App\Models\Service;



class PosteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
// Liste de postes différents dans les hôpitaux
$postes = [

    ['nom_poste' => 'Médecin généraliste', 'salaire_poste' => 4500, 'service_id' => 8],
    ['nom_poste' => 'Neurochirurgien', 'salaire_poste' => 7000, 'service_id' => 7],
    ['nom_poste' => 'Chirurgien', 'salaire_poste' => 6000, 'service_id' => 3],
    ['nom_poste' => 'Radiologue', 'salaire_poste' => 4500, 'service_id' => 6],
    ['nom_poste' => 'Pédiatre', 'salaire_poste' => 5000, 'service_id' => 2],
    ['nom_poste' => 'Oncologue', 'salaire_poste' => 5500, 'service_id' => 4],
    ['nom_poste' => 'Cardiologue', 'salaire_poste' => 6200, 'service_id' => 1],
    ['nom_poste' => 'Dermatologue', 'salaire_poste' => 4700, 'service_id' => 10],
    ['nom_poste' => 'Orthopédiste', 'salaire_poste' => 5200, 'service_id' => 9],
    ['nom_poste' => 'Sage-femme', 'salaire_poste' => 4200, 'service_id' => 5],
];

// Créez chaque poste dans la base de données
foreach ($postes as $poste) {
    Poste::create($poste);
}

// Nombre total de services disponibles
$nombre_services = 10;

// Ajoutez un poste d'infirmier pour chaque service
for ($service_id = 1; $service_id <= $nombre_services; $service_id++) {
    Poste::create([
        'nom_poste' => 'Infirmier',
        'salaire_poste' => 3300,
        'service_id' => $service_id,
    ]);



}
}

}
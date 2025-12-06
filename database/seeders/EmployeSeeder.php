<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employe;
use App\Models\Poste;
use App\Models\TypeEmploye;
use Illuminate\Support\Facades\Hash;




class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        


        $employes = [

            // Employé 1
            [
                'poste_id' => 7,
                'type_employe_id' => 1,
                'nom' => 'ali',
                'prenom' => 'ben ali',
                'num_tel' => '12345678',
                'adresse' => '122 rue des Hôpitaux',
                'date_naissance' => '1980-01-15',
                'date_arrivé' => '2020-06-01',
                'email' => 'ali.benali@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password123'),
            ],
            [
                'poste_id' => 5,
                'type_employe_id' => 4,
                'nom' => 'salma',
                'prenom' => 'ben salma',
                'num_tel' => '05061270',
                'adresse' => '132 rue des Hôpitaux',
                'date_naissance' => '1988-06-06',
                'date_arrivé' => '2019-11-25',
                'email' => 'salma.bensalma@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password159'),
            ],

            [
                'poste_id' => 3,
                'type_employe_id' => 3,
                'nom' => 'ahmed',
                'prenom' => 'ben ahmed',
                'num_tel' => '14570030',
                'adresse' => '009 rue des Hôpitaux',
                'date_naissance' => '1978-07-08',
                'date_arrivé' => '2018-04-10',
                'email' => 'ahmed.benahmed@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password789'),
            ],


            [
                'poste_id' => 6,
                'type_employe_id' => 2,
                'nom' => 'sami',
                'prenom' => 'ben sami',
                'num_tel' => '03147896',
                'adresse' => '774 rue des Hôpitaux',
                'date_naissance' => '1982-11-15',
                'date_arrivé' => '2019-05-22',
                'email' => 'sami.bensami@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password147'),
            ],

            [
                'poste_id' => 10,
                'type_employe_id' => 4,
                'nom' => 'rania',
                'prenom' => 'ben rania',
                'num_tel' => '06002114',
                'adresse' => '127 rue des Hôpitaux',
                'date_naissance' => '1990-04-18',
                'date_arrivé' => '2021-01-15',
                'email' => 'rania.benrania@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password258'),
            ],

            [
                'poste_id' => 4,
                'type_employe_id' => 4,
                'nom' => 'sara',
                'prenom' => 'ben sara',
                'num_tel' => '77000010',
                'adresse' => '132 rue des Hôpitaux',
                'date_naissance' => '1988-06-06',
                'date_arrivé' => '2019-11-25',
                'email' => 'sara.bensara@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password159'),
            ],
            
            [
                'poste_id' => 2,
                'type_employe_id' => 2,
                'nom' => 'nour',
                'prenom' => ' ben nour',
                'num_tel' => '55566602',
                'adresse' => '133 rue des Hôpitaux',
                'date_naissance' => '1981-10-10',
                'date_arrivé' => '2018-07-04',
                'email' => 'nour.bennour@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password753'),
            ],

            [
                'poste_id' => 1,
                'type_employe_id' => 1,
                'nom' => 'monia',
                'prenom' => 'ben monia',
                'num_tel' => '88877710',
                'adresse' => '134 rue des Hôpitaux',
                'date_naissance' => '1979-08-15',
                'date_arrivé' => '2017-05-08',
                'email' => 'monia.benmonia@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password456'),
            ],
            
            [
                'poste_id' => 9,
                'type_employe_id' => 3,
                'nom' => 'sahar',
                'prenom' => 'ben sahar',
                'num_tel' => '66422000',
                'adresse' => '135 rue des Hôpitaux',
                'date_naissance' => '1973-07-11',
                'date_arrivé' => '2016-09-15',
                'email' => 'sahar.bensahar@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password951'),
            ],
       
            [
                'poste_id' => 8,
                'type_employe_id' => 4,
                'nom' => 'mourad',
                'prenom' => 'ben mourad',
                'num_tel' => '33300074',
                'adresse' => '136 rue des Hôpitaux',
                'date_naissance' => '1985-03-02',
                'date_arrivé' => '2019-03-19',
                'email' => 'mourad.benmourad@gmail.com',
                'est_admin' => false,
                'password' => Hash::make('password852'),
            ],

           





            // Administrateur
            [
                'poste_id' => 4, 
                'type_employe_id' => 1, 
                'nom' => 'Admin',
                'prenom' => 'Super',
                'num_tel' => '54691078',
                'adresse' => '100 rue des Administrateurs',
                'date_naissance' => '1970-01-01',
                'date_arrivé' => '2021-01-01',
                'email' => 'admin@gmail.com',
                'est_admin' => true,
                'password' => Hash::make('adminpassword'), 
             ],

        ];

        // Ajoutez chaque employé à la base de données
        foreach ($employes as $employe) {
            Employe::create($employe);
        }











        


    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes'); // id de employé qui fait l'absence 
            $table->foreignId('remplaceur_id')->constrained('employes')->nullable(); // j'ai créer une colonne nommée "remplaceur " dans la table "absences" , cette colonne fait référence à un employé 
            $table->enum('statut', ['en_attente', 'approuvé','refuse'])->default('en_attente');
            $table->enum('periode_absence', ['matin', 'soir', 'nuit']);
            $table->string('raison');
            $table->enum('nbr_jours_absence', [1, 2]);
            $table->integer('nbr_max_absence')->default(2);
            $table->date('date_debut');
            $table->date('date_fin');

            $table->boolean('necessite'); // nécessité d'un remplaceur ( car les employé peuvent accepter d'etre un remplaceur par l'app)

            $table->timestamps();





        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};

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
        Schema::create('conges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes'); // id de employé qui fait l'absence 

            $table->timestamps();
            $table->foreignId('type_conge_id')->constrained('type_Conges'); // Clé étrangère vers la table "type_conges"
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('nbr_jours');
            $table->string('raison');
            $table->enum('statut', ['en_attente', 'approuve', 'refuse'])->default('en_attente');
            $table->string('photo')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conges');
    }
};

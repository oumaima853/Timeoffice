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
        Schema::create('employes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('poste_id')->constrained('postes');
    $table->foreignId('type_employe_id')->constrained('type_employes');
    $table->string('nom');
    $table->string('prenom');
    $table->string('num_tel');
    $table->string('adresse');
    $table->date('date_naissance');
    $table->date('date_arrivé');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->boolean('est_admin')->default(false); // Ajoutez une colonne pour indiquer si l'employé est un administrateur
    $table->string('image')->nullable();
    $table->integer('nbr_conge_pris')->nullable();
    $table->integer('nbr_heure_supp')->nullable();


    $table->rememberToken();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};

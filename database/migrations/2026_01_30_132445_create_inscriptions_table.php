<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
    $table->id();
    $table->string('matricule', 50)->unique();
    $table->date('date_inscription');
    $table->double('frais_inscription');
    $table->double('frais_mensuel');
    $table->enum('statut', ['ACTIVE', 'TERMINEE', 'TRANSFEREE']);
    $table->foreignId('eleve_id')->constrained('eleves')->cascadeOnDelete();
    $table->foreignId('classe_id')->constrained('classes')->cascadeOnDelete();
    $table->foreignId('annee_academique_id')->constrained('annee_academiques')->cascadeOnDelete();
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};

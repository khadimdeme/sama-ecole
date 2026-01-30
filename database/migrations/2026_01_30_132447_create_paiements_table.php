<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
    $table->id();
    $table->string('mois', 20);
    $table->double('montant_a_payer');
    $table->double('montant_paye')->default(0);
    $table->date('date_paiement')->nullable();
    $table->date('date_echeance');
    $table->enum('statut', ['NON_PAYE', 'PAYE_PARTIEL', 'PAYE', 'EN_RETARD']);
    $table->string('reference', 100)->nullable();
    $table->foreignId('inscription_id')->constrained('inscriptions')->cascadeOnDelete();
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
    $table->id();
    $table->string('reference', 100)->nullable();
    $table->date('date');
    $table->double('montant');
    $table->string('type_depense', 100);
    $table->string('mode_paiement', 50);
    $table->text('justificatif')->nullable();
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    
    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};

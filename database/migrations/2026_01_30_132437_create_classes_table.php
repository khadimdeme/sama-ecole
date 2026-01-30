<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
    $table->id();
    $table->string('libelle_classe', 50);
    $table->double('frais_mensuel');
    $table->foreignId('niveau_id')->constrained('niveaux')->cascadeOnDelete();
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};

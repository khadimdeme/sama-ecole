<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {Schema::create('eleves', function (Blueprint $table) {
    $table->id();
    $table->string('nom', 100);
    $table->string('prenom', 100);
    $table->text('adresse')->nullable();
    $table->date('date_naissance')->nullable();
    $table->enum('sexe', ['M', 'F'])->nullable();
    $table->foreignId('tuteur_id')->constrained('tuteurs')->cascadeOnDelete();
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};

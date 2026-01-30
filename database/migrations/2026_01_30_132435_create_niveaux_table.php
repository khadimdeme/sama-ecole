<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('niveaux', function (Blueprint $table) {
    $table->id();
    $table->string('libelle', 50);
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});



    }

    public function down(): void
    {
        Schema::dropIfExists('niveaux');
    }
};

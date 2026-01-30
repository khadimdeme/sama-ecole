<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('tuteurs', function (Blueprint $table) {
    $table->id();
    $table->string('nom', 100);
    $table->string('telephone', 30);
    $table->uuid('ecole_id');
    $table->timestamps();

    $table->foreign('ecole_id')->references('id')->on('ecoles')->cascadeOnDelete();
});

    }

    
    public function down(): void
    {
        Schema::dropIfExists('tuteurs');
    }
};

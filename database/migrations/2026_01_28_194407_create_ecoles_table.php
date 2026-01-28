<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
  public function up(): void
{
    Schema::create('ecoles', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('nom', 150);
        $table->text('adresse')->nullable();
        $table->string('telephone', 30)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('ecoles');
}   
   
};

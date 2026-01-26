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
            $table->string('numero_inscription')->unique();
            $table->string('nom_complet');
            $table->date('date_naissance');
            $table->string('adresse');
            $table->string('telephone_parent1');
            $table->string('telephone_parent2')->nullable();
            $table->string('niveau');
            $table->date('date_inscription');
            $table->unsignedBigInteger('cours_id');
            $table->timestamps();

            $table->foreign('cours_id')->references('id')->on('cours')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
}; 
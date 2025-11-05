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
        Schema::create('autorisations', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
            $table->string('cible');
            $table->foreignId('demandeur_id')->constrained('enseignants')->onDelete('cascade');
            $table->boolean('approuve')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorisations');
    }
};

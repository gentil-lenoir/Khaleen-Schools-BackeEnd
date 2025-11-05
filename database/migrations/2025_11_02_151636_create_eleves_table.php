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
        Schema::create('eleves', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('post_nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150)->nullable();
            $table->string('telephone', 20)->nullable();
            $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
            $table->integer('student_roll_number');
            
            // Informations parentales
            $table->string('parent_nom', 100);
            $table->string('parent_email', 150)->nullable();
            $table->string('parent_telephone', 20)->nullable();
            $table->string('origine', 100)->nullable();
            $table->string('etat', 50)->nullable();

            $table->foreignId('classe_id')->constrained('classes')->onDelete('cascade');
            $table->date('date_naissance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};

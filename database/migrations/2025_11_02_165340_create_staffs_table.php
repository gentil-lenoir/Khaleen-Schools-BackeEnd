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
    Schema::create('staffs', function (Blueprint $table) {
        $table->id();
        $table->string('nom', 100);
        $table->string('post_nom', 100);
        $table->string('prenom', 100);
        $table->foreignId('poste')->constrained('postes')->onDelete('cascade');
        $table->decimal('salaire', 12, 2)->default(0);
        $table->string('etat_civil', 50)->nullable();
        $table->string('origine', 100)->nullable();
        $table->string('adresse', 255)->nullable();
        $table->string('email', 150)->nullable()->unique();
        $table->string('telephone', 20)->nullable();
        $table->string('specialite');
        $table->foreignId('cours')->constrained('cours')->onDelete('cascade');
        $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
        $table->string('staff_key');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staffs');
    }
};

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
    Schema::create('enseignants', function (Blueprint $table) {
        $table->id();
        $table->string('nom', 100);
        $table->string('post_nom', 100);
        $table->string('prenom', 100);
        $table->string('email', 150)->unique();
        $table->string('telephone', 20);
        $table->string('matiere', 100);
        $table->string('specialite', 150)->nullable();
        $table->decimal('salaire', 12, 2)->default(0);
        $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enseignants');
    }
};

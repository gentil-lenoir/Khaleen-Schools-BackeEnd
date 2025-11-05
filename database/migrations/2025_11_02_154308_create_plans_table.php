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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->enum('plan', ['starter', 'pro', 'high', 'expert', 'ai']);
            $table->enum('staff_student_limit', [200, 'unllimited']);
            $table->enum('cloud', ['basic', 'standard', 'premium']);
            $table->enum('price', [0, 39, 99, 149, 249]);
            $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};

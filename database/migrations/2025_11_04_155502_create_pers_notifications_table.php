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
        Schema::create('pers_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('detail')->nullable();
            $table->foreignId('sender_id')->constrained('staff')->onDelete('cascade');
            $table->enum('type', ['alert', 'confirmation', 'request','message', 'news', 'admin', 'other']);
            $table->boolean('to_all')->default(false);
            $table->foreignId('school_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pers_notifications');
    }
};

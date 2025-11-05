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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // === PLAN ===
            $table->enum('plan', ['starter', 'pro', 'high', 'expert', 'ai'])->default('starter');

            $table->string('public_key')->unique();
            $table->string('secret_key')->unique();
            $table->string('password');
            $table->string('dns_index')->unique()->nullable();

            $table->string('logo')->nullable();

            $table->boolean('payment_state')->default(false);

            // === SCHOOL INFO ===
            $table->string('name')->nullable();
            $table->string('sigle')->nullable();
            $table->string('devise')->nullable();
            $table->enum('levels', ['primary', 'secondary', 'mixed'])->default('mixed');
            $table->enum('type', ['public', 'private', 'confesional', 'international', 'none'])->default('none');
            $table->string('religion')->nullable();
            $table->string('founding_year')->nullable();

            // === CONTACT ===
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('adress')->nullable();
            $table->string('po_box')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('country')->nullable();

            // === STAFF ===
            $table->unsignedBigInteger('staff_students')->nullable();
            $table->unsignedBigInteger('staff_teachers')->nullable();
            $table->string('staff_admin')->nullable();
            $table->string('staff_support')->nullable();

            // === FINANCES ===
            $table->string('finance_budget')->nullable();
            $table->string('finance_funding')->nullable();

            // === SOCIALS ===
            $table->string('social_facebook')->nullable();
            $table->string('social_youtube')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_instagram')->nullable();
            $table->string('social_other')->nullable();

            // === TIMESTAMP (depuis JSON)
            $table->timestamp('json_timestamp')->nullable();

            $table->timestamps();        
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

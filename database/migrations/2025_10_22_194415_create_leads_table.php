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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('belmar_id')->nullable()->index(); // ID из Belmar CRM
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->index();
            $table->string('phone');
            $table->string('country_code', 2)->default('GB');
            $table->string('language', 5)->default('en');
            $table->string('password')->default('qwerty12');
            $table->string('landing_url');
            $table->string('ip_address');
            $table->string('click_id')->nullable();
            $table->text('quiz_answers')->nullable();
            $table->string('custom1')->nullable();
            $table->string('custom2')->nullable();
            $table->string('custom3')->nullable();
            $table->string('autologin_url')->nullable();
            $table->string('status')->default('pending'); // pending, success, error
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['email', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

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
        Schema::create('m_users', function (Blueprint $table) {
            $table->id('mu_id');
            $table->string('mu_name');
            $table->string('mu_email')->unique();
            $table->string('mu_mobile')->nullable();
            $table->string('mu_password');
            $table->string('mu_role');
            $table->integer('mu_verify')->default(0);
            $table->timestamp('mu_last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_users');
    }
};

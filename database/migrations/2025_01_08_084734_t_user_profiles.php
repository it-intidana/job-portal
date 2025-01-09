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
        Schema::create('t_user_profiles', function (Blueprint $table) {
            $table->id('tsp_id');
            $table->text('tsp_alamat');
            $table->string('tsp_email');
            $table->integer('tsp_mobile')->nullable();
            $table->string('tsp_password');
            $table->string('tsp_role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_user_profiles');
    }
};

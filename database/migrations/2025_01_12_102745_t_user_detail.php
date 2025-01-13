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
        Schema::create('t_user_details', function (Blueprint $table) {
            $table->id('tsd_id');
            $table->integer('tsd_user_id');
            $table->string('tsd_married')->nullable();
            $table->string('tsd_umur')->nullable();
            $table->string('tsd_gender')->nullable();
            $table->string('tsd_education')->nullable();
            $table->string('tsd_experience')->nullable();            
            $table->integer('tsd_salary')->nullable();
            $table->text('tsd_summary')->nullable();
            $table->text('tsd_alamat')->nullable();            ;
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_user_details');
    }
};

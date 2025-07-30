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
        Schema::create('t_job_apply', function (Blueprint $table) {
            $table->id('tja_id');
            $table->integer('tja_job_id');
            $table->integer('tja_user_id');
            $table->integer('tja_progress');
            $table->timestamps();
            $table->date('tja_deleted_at')->nullable();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_job_apply');
    }
};

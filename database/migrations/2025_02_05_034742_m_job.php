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
        Schema::create('m_job', function (Blueprint $table) {
            $table->id('mj_id');
            $table->string('mj_title');
            $table->string('mj_location');
            $table->string('mj_type_job');
            $table->integer('mj_gaji_start');
            $table->integer('mj_gaji_end');
            $table->integer('mj_gaji_show');
            $table->string('mj_category');
            $table->string('mj_experience');
            $table->date('mj_start_date');
            $table->date('mj_end_date');
            $table->integer('mj_status');
            $table->text('mj_description');
            $table->text('mj_responsibility');
            $table->text('mj_kualifikasi');
            $table->text('mj_benefits');
            $table->integer('mj_useride');
            $table->integer('mj_userupde');
            $table->timestamps();
            $table->date('mj_deleted_at')->nullable();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_job');
    }
};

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
        Schema::create('t_images', function (Blueprint $table) {
            $table->id('ti_id');
            $table->integer('ti_user_id');
            $table->string('ti_image');
            $table->string('ti_url');
            $table->timestamps();
            $table->timestamp('ti_deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_images');
    }
};

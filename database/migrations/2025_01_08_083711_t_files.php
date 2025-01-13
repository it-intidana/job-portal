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
        Schema::create('t_files', function (Blueprint $table) {
            $table->id('tf_id');
            $table->integer('tf_user_id');
            $table->string('tf_filename');
            $table->string('tf_url');
            $table->timestamps();
            $table->timestamp('tf_deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_files');
    }
};

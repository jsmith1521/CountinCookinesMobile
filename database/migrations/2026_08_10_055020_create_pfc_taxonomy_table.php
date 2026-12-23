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
        Schema::create('pfc_taxonomy', function (Blueprint $table) {
            $table->id();
            $table->string('pfcv2_primary')->nullable();
            $table->string('pfcv2_detailed')->nullable();
            $table->text('pfcv2_description')->nullable();
            $table->string('pfcv1_primary')->nullable();
            $table->string('pfcv1_detailed')->nullable();
            $table->text('pfcv1_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pfc_taxonomy');
    }
};

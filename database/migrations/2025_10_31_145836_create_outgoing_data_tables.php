<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outgoing_data_table', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('nameofOutgoing', 191);
            $table->string('typeofOutgoing', 191);
            $table->string('frequencyofOutgoing', 191);
            $table->string('amountofOutgoing', 191);
            $table->string('budgetMonthYear', 191);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outgoing_data_table');
    }
};

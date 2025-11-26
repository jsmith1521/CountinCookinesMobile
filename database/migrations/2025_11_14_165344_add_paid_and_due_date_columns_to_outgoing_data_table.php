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
        Schema::table('outgoing_data_table', function (Blueprint $table) {
            $table->string('dueDate')->after('amountofOutgoing');
            $table->string('datePaid')->after('dueDate');
            $table->string('name')->after('user_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('outgoing_data_table', function (Blueprint $table) {
            $table->string('dueDate');
            $table->string('datePaid');
        });
    }
};

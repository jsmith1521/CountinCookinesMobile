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
        Schema::table('users', function (Blueprint $table) {
            $table->text('remember_token')
                ->nullable()
                ->after('skip_two_factor_auth')
                ->change();
            $table->timestamp('created_at')
                ->nullable()
                ->after('remember_token')
                ->change();
            $table->timestamp('updated_at')
                ->nullable()
                ->after('created_at')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

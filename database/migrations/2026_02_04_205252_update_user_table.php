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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_premium_user')->after('timezone')->default(false);
            $table->string('premium_subscription_start_date', 191)->after('is_premium_user')->nullable();
            $table->string('premium_subscription_end_date', 191)->after('premium_subscription_start_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_premium_user', 'premium_subscription_start_date', 'premium_subscription_end_date']);
        });
    }
};

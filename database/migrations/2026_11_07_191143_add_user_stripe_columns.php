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

            $table->string('stripe_subscription_id')
                ->nullable()
                ->after('stripe_id');

            $table->string('stripe_subscription_status')
                ->nullable()
                ->after('stripe_subscription_id');

            $table->timestamp('stripe_canceled_at')
                ->nullable()
                ->after('stripe_subscription_status');

            // Reorder existing columns

            $table->timestamp('email_verified_at')
                ->nullable()
                ->after('email')
                ->change();

            $table->string('password')
                ->after('email_verified_at')
                ->change();

            $table->string('timezone')
                ->nullable()
                ->after('password')
                ->change();

            $table->boolean('is_premium_user')
                ->default(false)
                ->after('timezone')
                ->change();

            $table->string('stripe_id')
                ->nullable()
                ->after('is_premium_user')
                ->change();

            $table->timestamp('trial_ends_at')
                ->nullable()
                ->after('stripe_canceled_at')
                ->change();

            $table->string('pm_type')
                ->nullable()
                ->after('trial_ends_at')
                ->change();

            $table->string('pm_last_four')
                ->nullable()
                ->after('pm_type')
                ->change();

            $table->timestamp('premium_subscription_start_date')
                ->nullable()
                ->after('pm_last_four')
                ->change();

            $table->timestamp('premium_subscription_end_date')
                ->nullable()
                ->after('premium_subscription_start_date')
                ->change();

            $table->boolean('weekly_bill_due_email_notification')
                ->default(false)
                ->after('premium_subscription_end_date')
                ->change();

            $table->boolean('monthly_create_new_budget_email_notification')
                ->default(false)
                ->after('weekly_bill_due_email_notification')
                ->change();

            $table->text('two_factor_secret')
                ->nullable()
                ->after('monthly_create_new_budget_email_notification')
                ->change();

            $table->text('two_factor_recovery_codes')
                ->nullable()
                ->after('two_factor_secret')
                ->change();

            $table->timestamp('two_factor_confirmed_at')
                ->nullable()
                ->after('two_factor_recovery_codes')
                ->change();

            $table->boolean('skip_two_factor_auth')
                ->default(false)
                ->after('two_factor_confirmed_at')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_subscription_id',
                'stripe_subscription_status',
                'stripe_canceled_at',
            ]);
        });
    }
};

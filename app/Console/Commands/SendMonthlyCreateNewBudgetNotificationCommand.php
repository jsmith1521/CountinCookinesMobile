<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\SendMonthlyCreateNewBudgetNotification;

class SendMonthlyCreateNewBudgetNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-monthly-create-new-budget-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a monthly notification to create a new budget';

    /**
     * Execute the console command.
     */
    public function handle(Request $Request)
    {
        $users = User::select('id', 'name', 'email')
            ->where('monthly_create_new_budget_email_notification', '=', true)
            ->whereNotNull('email_verified_at')
            ->where('active', '=', 1)
            ->get();
        foreach ($users as $user) {
            Mail::to($user->email)->send(new SendMonthlyCreateNewBudgetNotification($user));
        }
        return 'Emails sent';
    }
}

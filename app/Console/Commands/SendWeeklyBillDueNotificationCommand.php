<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\SendWeeklyBillDueNotification;
use App\Http\Controllers\GetUserInfoController;
use Illuminate\Support\Facades\DB;
use App\Models\outgoing_data_table;

class SendWeeklyBillDueNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-weekly-bill-due-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a weekly notification for upcoming bill due dates';

    /**
     * Execute the console command.
     */
    public function handle(Request $Request)
    {
        $GetUserInfoController = new GetUserInfoController();
        $weekRange = $GetUserInfoController->rangeWeek(date("Y-m-d"));
        $billsDue = DB::table('users')
            ->join('outgoing_data_table', 'outgoing_data_table.user_id', '=', 'users.id')
            ->select('users.id as users_id', 'users.name as userName', 'users.email', 'users.timezone', 'outgoing_data_table.*')
            ->whereNotNull('users.email_verified_at')
            ->where('users.weekly_bill_due_email_notification', '=', true)
            ->whereBetween('outgoing_data_table.dueDate', [$weekRange['start'], $weekRange['end']])
            ->where('users.active', '=', true)
            ->whereNotNull('users.timezone')
            ->get();
        if (count($billsDue) > 0) {
            $currentId = 0;
            $filteredBillsDue = [];
            for ($i = 0; $i < count($billsDue); $i++) {
                if ($currentId != $billsDue[$i]->users_id && $currentId == 0) {
                    $currentId = $billsDue[$i]->users_id;
                } else if ($currentId != $billsDue[$i]->users_id) {
                    $currentId = $billsDue[$i]->users_id;
                    $timezone = explode("(", $filteredBillsDue[0]->timezone)[0];
                    Mail::to($filteredBillsDue[0]->email)->send(new SendWeeklyBillDueNotification($filteredBillsDue))->timezone($timezone)->at('8:00');
                    $filteredBillsDue = [];
                }
                $filteredBillsDue[] = $billsDue[$i];
            }
            // send last email after for loop is finished
            if (count($filteredBillsDue) > 0) {
                Mail::to($filteredBillsDue[0]->email)->send(new SendWeeklyBillDueNotification($filteredBillsDue));
            }
            return 'Emails sent';
        }
    }
}

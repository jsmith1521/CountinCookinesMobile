<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\incoming_data_table;
use App\Models\outgoing_data_table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\SendUserBudgetImportNotification;

class SendUserBudgetImportNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-budget-import-ready-for-review-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a notification when a budget import, requested by the user, is ready for review';

    /**
     * Execute the console command.
     */
    public function handle(Request $Request)
    {
        if ($Request->hasFile('import-csv-uploader')) {
            $csvfile = $Request->file('import-csv-uploader');
            $file = fopen($csvfile->getRealPath(), 'r');
            while (!feof($file)) {
                $row = fgets($file);
                $rowArray = explode(',', $row);
                if (count($rowArray) == 6) {
                    $incoming_data_table = new incoming_data_table();
                    $incoming_data_table->user_id = $Request->user()->id;
                    $incoming_data_table->name = str_replace('"', '', $rowArray[0]);
                    $incoming_data_table->nameofIncome = str_replace('"', '', $rowArray[1]);
                    $incoming_data_table->typeofIncome = str_replace('"', '', $rowArray[2]);
                    $incoming_data_table->frequencyofIncome = str_replace('"', '', $rowArray[3]);
                    $incoming_data_table->amountofIncome = str_replace('"', '', $rowArray[4]);
                    $incoming_data_table->budgetMonthYear = str_replace('"', '', $rowArray[5]);
                    $incoming_data_table->save();
                } else if (count($rowArray) == 8) {
                    $outgoing_data_table = new outgoing_data_table();
                    $outgoing_data_table->user_id = $Request->user()->id;
                    $outgoing_data_table->name = str_replace('"', '', $rowArray[0]);
                    $outgoing_data_table->nameofOutgoing = str_replace('"', '', $rowArray[1]);
                    $outgoing_data_table->typeofOutgoing = str_replace('"', '', $rowArray[2]);
                    $outgoing_data_table->frequencyofOutgoing = str_replace('"', '', $rowArray[3]);
                    $outgoing_data_table->amountofOutgoing = str_replace('"', '', $rowArray[4]);
                    $outgoing_data_table->dueDate = str_replace('"', '', $rowArray[5]);
                    $outgoing_data_table->datePaid = str_replace('"', '', $rowArray[6]);
                    $outgoing_data_table->budgetMonthYear = str_replace('"', '', $rowArray[7]);
                    $outgoing_data_table->save();
                }
            }
        }
        Mail::to($Request->user()->email)->send(new SendUserBudgetImportNotification($Request->user()));
        return 'Emails sent';
    }
}

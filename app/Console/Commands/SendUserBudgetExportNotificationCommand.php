<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\SendUserBudgetExportNotification;

class SendUserBudgetExportNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-budget-export-ready-for-review-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a notification when a budget export, requested by the user, is ready for review';

    /**
     * Execute the console command.
     */
    public function handle(Request $Request)
    {
        // get the data needed
        $posts = $Request->all();
        if ($posts[0]['key'] === 'dataAvailableBudgetNames') {
            $budgetName = $posts[0]['value'];
        }
        if ($posts[1]['key'] === 'dataAvailableBudgetDates') {
            $dataAvailableBudgetDatesArray = explode(',', $posts[1]['value']);
        }
        $dataReturnedIncoming = DB::table('incoming_data_table as idt')
            ->where('idt.user_id', '=', $Request->user()->id)
            ->where('idt.name', '=', $budgetName)
            ->whereIn('idt.budgetMonthYear', $dataAvailableBudgetDatesArray)
            ->get();
        $dataReturnedOutgoing = DB::table('outgoing_data_table as odt')
            ->where('odt.user_id', '=', $Request->user()->id)
            ->where('odt.name', '=', $budgetName)
            ->whereIn('odt.budgetMonthYear', $dataAvailableBudgetDatesArray)
            ->get();
        if (!$dataReturnedOutgoing && !$dataReturnedIncoming) {
            $data = [
                'status' => 422,
                'message' => 'User info for Export data not found',
                'dataReturnedIncoming' => $dataReturnedIncoming,
                'dataReturnedOutgoing' => $dataReturnedOutgoing,
            ];
            return response()->json($data, 422);
        }
        $path = storage_path("app\private\user_docs\\");
        $fileName = $Request->user()->id . date('Ymdhis') . 'budgetexport.csv';
        $file = fopen($path . $fileName, 'w');
        fputcsv($file, [$budgetName]);
        $columnsIncoming = ['Name of Budget', 'Name of Income', 'Type of Income', 'Frequency of Income', 'Amount of Income', 'Budget Month Year'];
        fputcsv($file, $columnsIncoming);
        foreach ($dataReturnedIncoming as $income) {
            $data = [
                'Name of Budget' => $income->name,
                'Name of Income' => $income->nameofIncome,
                'Type of Income' => $income->typeofIncome,
                'Frequency of Income' => $income->frequencyofIncome,
                'Amount of Income' => $income->amountofIncome,
                'Budget Month Year' => $income->budgetMonthYear,
            ];
            fputcsv($file, $data);
        }
        $columnsOutgoing = ['Name of Budget', 'Name of Outgoing', 'Type of Outgoing', 'Frequency of Outgoing', 'Amount of Outgoing', 'Due Date', 'Date Paid', 'Budget Month Year'];
        fputcsv($file, $columnsOutgoing);
        foreach ($dataReturnedOutgoing as $outgoing) {
            $data = [
                'Name of Budget' => $outgoing->name,
                'Name of Outgoing' => $outgoing->nameofOutgoing,
                'Type of Outgoing' => $outgoing->typeofOutgoing,
                'Frequency of Outgoing' => $outgoing->frequencyofOutgoing,
                'Amount of Outgoing' => $outgoing->amountofOutgoing,
                'Due Date' => $outgoing->dueDate,
                'Date Paid' => $outgoing->datePaid,
                'budget Month Year' => $outgoing->budgetMonthYear,
            ];
            fputcsv($file, $data);
        }
        fclose($file);
        Mail::to($Request->user()->email)->send(new SendUserBudgetExportNotification($Request->user(), $fileName));
        return 'Emails sent';
    }
}

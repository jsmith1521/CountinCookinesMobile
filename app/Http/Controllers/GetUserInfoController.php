<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class GetUserInfoController extends Controller
{
    public function getCurrentMonthYearForQuery()
    {
        return date('n') . "/" . date('Y');
    }

    public function rangeWeek($datestr)
    {
        date_default_timezone_set(date_default_timezone_get());
        $dt = strtotime($datestr);
        return array(
            "start" => date('N', $dt) == 1 ? date('Y-m-d', $dt) : date('Y-m-d', strtotime('last monday', $dt)),
            "end" => date('N', $dt) == 7 ? date('Y-m-d', $dt) : date('Y-m-d', strtotime('next sunday', $dt))
        );
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserInfoDonutIncoming(Request $Request)
    {
        $date = $_GET['date'] ?? $this->getCurrentMonthYearForQuery();
        $name = $_GET['name'] ?? '';
        $userData = DB::table('incoming_data_table')
            ->select(
                DB::raw('nameofIncome as name, cast(amountofIncome as UNSIGNED) as total, frequencyofIncome')
            )
            ->where('user_id', '=', $Request->user()->id)
            ->where('budgetMonthYear', '=', $date)
            ->where('name', '=', $name)
            ->get();
        if (!$userData) {
            $data = [
                'status' => 422,
                'message' => 'User info not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'data' => $userData,
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserInfoDonutOutgoing(Request $Request)
    {
        $date = $_GET['date'] ?? $this->getCurrentMonthYearForQuery();
        $name = $_GET['name'] ?? '';
        $userData = DB::table('outgoing_data_table')
            ->select(
                DB::raw('nameofOutgoing as name, cast(amountofOutgoing as UNSIGNED) as total, frequencyofOutgoing')
            )
            ->where('user_id', '=', $Request->user()->id)
            ->where('budgetMonthYear', '=', $date)
            ->where('name', '=', $name)
            ->get();
        if (!$userData) {
            $data = [
                'status' => 422,
                'message' => 'User info not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'data' => $userData
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserInfoBarIncomingOutgoing(Request $Request)
    {
        // get the data needed
        $name = $_GET['name'] ?? '';
        $incoming_data_table = DB::table('incoming_data_table')
            ->select('amountofIncome', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->get();
        if (!$incoming_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->select('amountofOutgoing', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $nameArrayincoming = [];
        $valuesArrayincoming = [];
        $nameArrayoutgoing = [];
        $valuesArrayoutgoing = [];
        $returndata = [];
        // change months from number to char
        foreach ($incoming_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $dateArray[0] = date('F', mktime(0, 0, 0, $dateArray[0], 10));
            $row->budgetMonthYear = implode('/', $dateArray);
            if (!in_array($row->budgetMonthYear, $nameArrayincoming)) {
                $nameArrayincoming[] = $row->budgetMonthYear;
                $valuesArrayincoming[$row->budgetMonthYear] = 0;
            }
            $valuesArrayincoming[$row->budgetMonthYear] += $row->amountofIncome;
        }
        foreach ($outgoing_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $dateArray[0] = date('F', mktime(0, 0, 0, $dateArray[0], 10));
            $row->budgetMonthYear = implode('/', $dateArray);
            if (!in_array($row->budgetMonthYear, $nameArrayoutgoing)) {
                $nameArrayoutgoing[] = $row->budgetMonthYear;
                $valuesArrayoutgoing[$row->budgetMonthYear] = 0;
            }
            $valuesArrayoutgoing[$row->budgetMonthYear] += $row->amountofOutgoing;
        }
        // create arrays
        foreach ($nameArrayincoming as $row) {
            $returndata[] = [
                'name' => $row,
                'Incoming' => 0,
                'Outgoing' => 0,
            ];
        }
        // add values to arrays
        foreach ($returndata as $row) {
            foreach ($valuesArrayincoming as $key => $value) {
                if ($row['name'] == $key) {
                    $row['Incoming'] = $value;
                    $returndata2[] = $row;
                }
            }
        }
        foreach ($returndata2 as $row) {
            foreach ($valuesArrayoutgoing as $key => $value) {
                if ($row['name'] == $key) {
                    $row['Outgoing'] = $value;
                    $finalreturndata[] = $row;
                }
            }
        }
        $data = [
            'status' => 200,
            'data' => $finalreturndata,
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserInfoLineIncomingOutgoing(Request $Request)
    {
        // get the data needed
        $name = $_GET['name'] ?? '';
        $incoming_data_table = DB::table('incoming_data_table')
            ->select('amountofIncome', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->get();
        if (!$incoming_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->select('amountofOutgoing', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $nameArrayincoming = [];
        $valuesArrayincoming = [];
        $nameArrayoutgoing = [];
        $valuesArrayoutgoing = [];
        $returndata = [];
        // change months from number to char
        foreach ($incoming_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $dateArray[0] = date('F', mktime(0, 0, 0, $dateArray[0], 10));
            $row->budgetMonthYear = implode('/', $dateArray);
            if (!in_array($row->budgetMonthYear, $nameArrayincoming)) {
                $nameArrayincoming[] = $row->budgetMonthYear;
                $valuesArrayincoming[$row->budgetMonthYear] = 0;
            }
            $valuesArrayincoming[$row->budgetMonthYear] += $row->amountofIncome;
        }
        foreach ($outgoing_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $dateArray[0] = date('F', mktime(0, 0, 0, $dateArray[0], 10));
            $row->budgetMonthYear = implode('/', $dateArray);
            if (!in_array($row->budgetMonthYear, $nameArrayoutgoing)) {
                $nameArrayoutgoing[] = $row->budgetMonthYear;
                $valuesArrayoutgoing[$row->budgetMonthYear] = 0;
            }
            $valuesArrayoutgoing[$row->budgetMonthYear] += $row->amountofOutgoing;
        }
        // create arrays
        foreach ($nameArrayincoming as $row) {
            $returndata[] = [
                'date' => $row,
                'Incoming' => 0,
                'Outgoing' => 0,
            ];
        }
        // add values to arrays
        foreach ($returndata as $row) {
            foreach ($valuesArrayincoming as $key => $value) {
                if ($row['date'] == $key) {
                    $row['Incoming'] = $value;
                    $returndata2[] = $row;
                }
            }
        }
        foreach ($returndata2 as $row) {
            foreach ($valuesArrayoutgoing as $key => $value) {
                if ($row['date'] == $key) {
                    $row['Outgoing'] = $value;
                    $finalreturndata[] = $row;
                }
            }
        }
        $data = [
            'status' => 200,
            'data' => $finalreturndata,
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getAvailableBudgetDates(Request $Request)
    {
        $NameBudgetMonthYear = DB::table('incoming_data_table')
            ->select('name', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->distinct()
            ->get();
        if (!$NameBudgetMonthYear) {
            $data = [
                'status' => 422,
                'message' => 'budget name not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'data' => $NameBudgetMonthYear
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserMonthlyDetailsIncoming(Request $Request)
    {
        $date = $_GET['date'] ?? '';
        $name = $_GET['name'] ?? '';
        $incoming_data_table = DB::table('incoming_data_table')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->where('budgetMonthYear', '=', $date)
            ->get();
        if (!$incoming_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'incoming_data_table' => $incoming_data_table,
        ];
        return response()->json($data, 200);
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserMonthlyDetailsOutgoing(Request $Request)
    {
        $date = $_GET['date'] ?? '';
        $name = $_GET['name'] ?? '';
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->where('budgetMonthYear', '=', $date)
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $data = [
            'status' => 200,
            'outgoing_data_table' => $outgoing_data_table,
        ];
        return response()->json($data, 200);
    }

    /**
     * Summary of getUserBillsDueThisWeek
     * @param Request $Request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserBillsDueThisWeek(Request $Request)
    {
        // get the data needed
        $date = $_GET['date'] ?? '';
        $name = $_GET['name'] ?? '';
        $filteredBills = [];
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->where('budgetMonthYear', '=', $date)
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for Bills Due This Week not found'
            ];
            return response()->json($data, 422);
        }
        $weekRange = $this->rangeWeek(date("Y-m-d"));
        foreach ($outgoing_data_table as $bill) {
            $start = strtotime($weekRange['start']);
            $end = strtotime($weekRange['end']);
            $dueDate = strtotime($bill->dueDate);
            if ($dueDate > $start && $dueDate < $end) {
                $filteredBills[] = $bill;
            }
        }
        $data = [
            'status' => 200,
            'data' => $filteredBills,
        ];
        return response()->json($data, 200);
    }

    /**
     * Summary of getUserBillsDueThisWeek
     * @param Request $Request
     */
    public function createExportBudgetCSV(Request $Request)
    {
        try {
            Artisan::call('email:send-budget-export-ready-for-review-notification');
            $data = [
                'status' => 200,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $e->getResponse();
            $data = [
                'status' => 100,
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Summary of getUserBillsDueThisWeek
     * @param mixed $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadExport($filename)
    {
        $file_path = storage_path("app\private\user_docs\\") . $filename;
        return response()->download($file_path);
    }

}

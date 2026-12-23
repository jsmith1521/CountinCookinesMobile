<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GetUserInfoController extends Controller
{
    function sortByMonthYearLabel(array $data): array
    {
        usort($data, function ($a, $b) {
            $timeA = strtotime($a['monthYearLabel']);
            $timeB = strtotime($b['monthYearLabel']);
            return $timeA <=> $timeB;
        });

        return $data;
    }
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

    public function rangeSixMonthsAgo($Request, $name)
    {
        $date = date("Y-m-d");
        $today = date('m/Y');
        $oneMonthsAgo = date("m/Y", strtotime("-1 months", strtotime($date)));
        $twoMonthsAgo = date("m/Y", strtotime("-2 months", strtotime($date)));
        $threeMonthsAgo = date("m/Y", strtotime("-3 months", strtotime($date)));
        $fourMonthsAgo = date("m/Y", strtotime("-4 months", strtotime($date)));
        $fiveMonthsAgo = date("m/Y", strtotime("-5 months", strtotime($date)));
        $sixMonthsAgo = date("m/Y", strtotime("-6 months", strtotime($date)));
        Log::info(
            'GetUserInfoController:rangeSixMonthsAgo:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $currentMonthBudget = DB::table('incoming_data_table')
            ->select('id')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->where('budgetMonthYear', '=', $today)
            ->get();
        if ($currentMonthBudget) {
            return [$today, $oneMonthsAgo, $twoMonthsAgo, $threeMonthsAgo, $fourMonthsAgo, $fiveMonthsAgo];
        }
        return [$oneMonthsAgo, $twoMonthsAgo, $threeMonthsAgo, $fourMonthsAgo, $fiveMonthsAgo, $sixMonthsAgo];
    }

    /**
     * Show the user's profile settings page.
     */
    public function getUserInfoPieIncoming(Request $Request)
    {
        $date = $_GET['date'] ?? $this->getCurrentMonthYearForQuery();
        $name = $_GET['name'] ?? '';
        Log::info(
            'GetUserInfoController:getUserInfoPieIncoming:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $userData = DB::table('incoming_data_table')
            ->select(
                DB::raw('nameofIncome as title, cast(amountofIncome as UNSIGNED) as Amount, frequencyofIncome, typeofIncome as type')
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
    public function getUserInfoPieOutgoing(Request $Request)
    {
        $date = $_GET['date'] ?? $this->getCurrentMonthYearForQuery();
        $name = $_GET['name'] ?? '';
        Log::info(
            'GetUserInfoController:getUserInfoPieOutgoing:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $userData = DB::table('outgoing_data_table')
            ->select(
                DB::raw('nameofOutgoing as title, cast(amountofOutgoing as UNSIGNED) as Amount, frequencyofOutgoing, typeofOutgoing as type')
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
     * Summary of getUserInfoBarIncomingOutgoing
     * @param Request $Request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserInfoBarIncomingOutgoing(Request $Request)
    {
        // get the data needed
        $name = $_GET['name'] ?? '';
        Log::info(
            'GetUserInfoController:getUserInfoBarIncomingOutgoing:incoming_data_table:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $incoming_data_table = DB::table('incoming_data_table')
            ->select('amountofIncome', 'budgetMonthYear', 'frequencyofIncome')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->whereIn('budgetMonthYear', $this->rangeSixMonthsAgo($Request, $name))
            ->orderBy('budgetMonthYear')
            ->get();
        if (!$incoming_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        Log::info(
            'GetUserInfoController:getUserInfoBarIncomingOutgoing:outgoing_data_table:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->select('amountofOutgoing', 'budgetMonthYear', 'frequencyofOutgoing')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->whereIn('budgetMonthYear', $this->rangeSixMonthsAgo($Request, $name))
            ->orderBy('budgetMonthYear')
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        // Build month → incoming totals
        $incomingMonths = [];
        foreach ($incoming_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $monthKey = $dateArray[1] . '-' . $dateArray[0] . '-1';

            if (!isset($incomingMonths[$monthKey])) {
                $incomingMonths[$monthKey] = 0;
            }
            switch ($row->frequencyofIncome) {
                case 'Weekly':
                    $incomingMonths[$monthKey] += $row->amountofIncome * 4;
                    break;
                case 'Bi-Weekly':
                    $incomingMonths[$monthKey] += $row->amountofIncome * 2;
                    break;
                case 'Yearly':
                    $incomingMonths[$monthKey] += $row->amountofIncome * 12;
                    break;
                default:
                    $incomingMonths[$monthKey] += $row->amountofIncome;
                    break;
            }
        }
        // Build month → outgoing totals
        $outgoingMonths = [];
        foreach ($outgoing_data_table as $row) {
            $dateArray = explode('/', $row->budgetMonthYear);
            $monthKey = $dateArray[1] . '-' . $dateArray[0] . '-1';
            if (!isset($outgoingMonths[$monthKey])) {
                $outgoingMonths[$monthKey] = 0;
            }
            $outgoingMonths[$monthKey] += $row->amountofOutgoing;
        }
        // Build unified month list (fixes missing months)
        $allMonths = array_unique(
            array_merge(
                array_keys($incomingMonths),
                array_keys($outgoingMonths)
            )
        );
        sort($allMonths);
        // Keep only current last 5 months (max 6 months total)
        $monthsToShow = array_slice($allMonths, -6);
        // Build final output
        $finalreturndata = [];
        foreach ($monthsToShow as $month) {
            $finalreturndata[] = [
                'date' => $month,
                'Incoming' => $incomingMonths[$month] ?? 0,
                'Outgoing' => $outgoingMonths[$month] ?? 0,
            ];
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
    public function getUserInfoAreaIncomingOutgoing(Request $Request)
    {
        // get the data needed
        $name = $_GET['name'] ?? '';
        Log::info(
            'GetUserInfoController:getUserInfoAreaIncomingOutgoing:incoming_data_table:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
        $incoming_data_table = DB::table('incoming_data_table')
            ->select('amountofIncome', 'budgetMonthYear', 'frequencyofIncome')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->orderBy('budgetMonthYear')
            ->get();
        if (!$incoming_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        Log::info(
            'GetUserInfoController:getUserInfoAreaIncomingOutgoing:outgoing_data_table:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
        $outgoing_data_table = DB::table('outgoing_data_table')
            ->select('amountofOutgoing', 'budgetMonthYear', 'frequencyofOutgoing')
            ->where('user_id', '=', $Request->user()->id)
            ->where('name', '=', $name)
            ->orderBy('budgetMonthYear')
            ->get();
        if (!$outgoing_data_table) {
            $data = [
                'status' => 422,
                'message' => 'User info for bar chart not found'
            ];
            return response()->json($data, 422);
        }
        $dateArrayincoming = [];
        $valuesArrayincoming = [];
        $dataArrayoutgoing = [];
        $valuesArrayoutgoing = [];
        $returndata = [];

        // ---------- INCOMING ----------
        foreach ($incoming_data_table as $row) {
            $monthKey = $row->budgetMonthYear; // MM/YYYY

            if (!isset($valuesArrayincoming[$monthKey])) {
                $valuesArrayincoming[$monthKey] = 0;
            }

            switch ($row->frequencyofIncome) {
                case 'Weekly':
                    $valuesArrayincoming[$monthKey] += $row->amountofIncome * 4;
                    break;
                case 'Bi-Weekly':
                    $valuesArrayincoming[$monthKey] += $row->amountofIncome * 2;
                    break;
                case 'Yearly':
                    $valuesArrayincoming[$monthKey] += $row->amountofIncome * 12;
                    break;
                default:
                    $valuesArrayincoming[$monthKey] += $row->amountofIncome;
                    break;
            }
        }

        // ---------- OUTGOING ----------
        foreach ($outgoing_data_table as $row) {
            $monthKey = $row->budgetMonthYear; // MM/YYYY

            if (!isset($valuesArrayoutgoing[$monthKey])) {
                $valuesArrayoutgoing[$monthKey] = 0;
            }

            switch ($row->frequencyofOutgoing) {
                case 'Weekly':
                    $valuesArrayoutgoing[$monthKey] += $row->amountofOutgoing * 4;
                    break;
                case 'Bi-Weekly':
                    $valuesArrayoutgoing[$monthKey] += $row->amountofOutgoing * 2;
                    break;
                case 'Yearly':
                    $valuesArrayoutgoing[$monthKey] += $row->amountofOutgoing * 12;
                    break;
                default:
                    $valuesArrayoutgoing[$monthKey] += $row->amountofOutgoing;
                    break;
            }
        }

        // ---------- unified month list ----------
        $allMonths = array_unique(
            array_merge(
                array_keys($valuesArrayincoming),
                array_keys($valuesArrayoutgoing)
            )
        );

        // sort MM/YYYY chronologically
        usort($allMonths, function ($a, $b) {
            [$ma, $ya] = explode('/', $a);
            [$mb, $yb] = explode('/', $b);
            return ($ya <=> $yb) ?: ($ma <=> $mb);
        });

        // ---------- build continuous month range ----------
        $firstMonth = $allMonths[0];
        $lastMonth = end($allMonths);

        [$startM, $startY] = explode('/', $firstMonth);
        [$endM, $endY] = explode('/', $lastMonth);

        $continuousMonths = [];
        $cur = new \DateTime("$startY-$startM-01");
        $end = new \DateTime("$endY-$endM-01");

        while ($cur <= $end) {
            $continuousMonths[] = $cur->format('m/Y');
            $cur->modify('+1 month');
        }

        // ---------- LIMIT TO CURRENT + LAST 5 MONTHS ----------
        $monthsToShow = array_slice($continuousMonths, -9);

        // ---------- final output ----------
        $returndata = [];

        foreach ($monthsToShow as $key) {
            [$month, $year] = explode('/', $key);

            $returndata[] = [
                'month' => $month,
                'monthLabel' => date('F', mktime(0, 0, 0, $month, 10)),
                'monthYearLabel' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
                'Incoming' => $valuesArrayincoming[$key] ?? 0,
                'Outgoing' => $valuesArrayoutgoing[$key] ?? 0,
            ];
        }

        return response()->json([
            'status' => 200,
            'data' => $returndata,
        ]);

    }

    /**
     * Show the user's profile settings page.
     */
    public function getAvailableBudgetDates(Request $Request)
    {
        Log::info(
            'GetUserInfoController:getAvailableBudgetDates:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
        $NameBudgetMonthYear = DB::table('incoming_data_table')
            ->select('name', 'budgetMonthYear')
            ->where('user_id', '=', $Request->user()->id)
            ->orderBy('budgetMonthYear')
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
        Log::info(
            'GetUserInfoController:getUserMonthlyDetailsIncoming:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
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
        Log::info(
            'GetUserInfoController:getUserMonthlyDetailsOutgoing:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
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
        Log::info(
            'GetUserInfoController:getUserBillsDueThisWeek:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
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
     * Summary of frontendLogging
     * @param Request $Request
     * @return \Illuminate\Http\JsonResponse
     */
    public function frontendLogging(Request $Request)
    {    
        $message = $Request->input('message');
        $data = $Request->input('data');
        $where = $Request->input('where');
        Log::channel($where)->info($message, ['data' => $data]);
        return response()->json(['message' => 'Log received'], 200);
    }
}

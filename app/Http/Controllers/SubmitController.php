<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Models\incoming_data_table;
use App\Models\outgoing_data_table;
use Validator;
use Illuminate\Support\Facades\Log;

class SubmitController extends Controller
{

    private function validateData($data, $validateName, $validateValue)
    {
        $valid = Validator::make(
            [$data],
            rules: [
                $validateName => $validateValue,
            ]
        );
        if ($valid->fails()) {
            $data = [
                'status' => 422,
                'message' => $valid->messages(),
            ];
            return response()->json($data, 422);
        }
    }

    private function tableDateIncomingArray()
    {
        return [
            'nameofIncome' => null,
            'typeofIncome' => null,
            'frequencyofIncome' => null,
            'amountofIncome' => null,
        ];
    }

    private function tableDateOutgoingArray()
    {
        return [
            'nameofOutgoing' => null,
            'typeofOutgoing' => null,
            'frequencyofOutgoing' => null,
            'amountofOutgoing' => null,
            'dueDate' => null,
            'datePaid' => null,
        ];
    }

    /**
     * Show the user's profile settings page.
     */
    public function saveIncomeInfo(Request $Request)
    {
        Log::info('submitController:saveIncomeInfo:callFunction', 
            [   
                'user_id' => $Request->user()->id, 
                'budgetName' => $Request->input('budgetName'), 
                'budgetMonthYear' => $Request->input('budgetMonthYear')
            ]
        );
        $posts = $Request->all();
        $userId = $Request->user()->id;
        $i = 0;
        $budgetName = $posts[0]['value'];
        $budgetMonthYear = $posts[1]['value'];
        $incoming_data_table = new incoming_data_table();
        foreach ($posts as $post) {
            $this->validateData($post['value'], $post['key'], 'required');
            switch ($post['key']) {
                case 'NameofIncome':
                    $incoming_data_table->nameofIncome = $post['value'];
                    $i++;
                    break;
                case 'TypeofIncome':
                    $incoming_data_table->typeofIncome = $post['value'];
                    $i++;
                    break;
                case 'FrequencyofIncome':
                    $incoming_data_table->frequencyofIncome = $post['value'];
                    $i++;
                    break;
                case 'AmountofIncome':
                    $incoming_data_table->amountofIncome = $post['value'];
                    $i++;
                    break;
            }
            if ($i % 4 == 0 && $i != 0) {
                $incoming_data_table->budgetMonthYear = $budgetMonthYear;
                $incoming_data_table->user_id = $userId;
                $incoming_data_table->name = $budgetName;
                $incoming_data_table->save();
                $incoming_data_table = new incoming_data_table;
            }
        }
        $data = [
            'status' => 200,
            'message' => 'saveIncomeInfo saved successfully',
        ];
        return response()->json($data);
    }

    /**
     * Show the user's profile settings page.
     */
    public function saveOutgoingInfo(Request $Request)
    {
        Log::info(
            'submitController:saveOutgoingInfo:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $posts = $Request->all();
        $userId = $Request->user()->id;
        $i = 0;
        $budgetMonthYear = $posts[0]['value'];
        $budgetName = $posts[1]['value'];
        $outgoing_data_table = new outgoing_data_table;
        foreach ($posts as $post) {
            $this->validateData($post['value'], $post['key'], 'required');
            switch ($post['key']) {
                case 'NameofOutgoing':
                    $outgoing_data_table->nameofOutgoing = $post['value'];
                    $i++;
                    break;
                case 'TypeofOutgoing':
                    $outgoing_data_table->typeofOutgoing = $post['value'];
                    $i++;
                    break;
                case 'FrequencyofOutgoing':
                    $outgoing_data_table->frequencyofOutgoing = $post['value'];
                    $i++;
                    break;
                case 'AmountofOutgoing':
                    $outgoing_data_table->amountofOutgoing = $post['value'];
                    $i++;
                    break;
                case 'DueDate':
                    $outgoing_data_table->dueDate = $post['value'];
                    $i++;
                    break;
                case 'DatePaid':
                    $outgoing_data_table->datePaid = $post['value'];
                    $i++;
                    break;
            }
            if ($i % 6 == 0 && $i != 0) {
                $outgoing_data_table->budgetMonthYear = $budgetMonthYear;
                $outgoing_data_table->user_id = $userId;
                $outgoing_data_table->name = $budgetName;
                $outgoing_data_table->save();
                $outgoing_data_table = new outgoing_data_table;
            }
        }
        $data = [
            'status' => 200,
            'message' => 'saveOutgoingInfo saved successfully',
        ];
        return response()->json($data);
    }

    public function saveEditIncomeInfo(Request $Request)
    {
        Log::info(
            'submitController:saveEditIncomeInfo:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $posts = $Request->all();
        $i = 0;
        $rowToUpdate = 0;
        $budgetMonthYear = $posts[0]['value'];
        $budgetName = $posts[1]['value'];
        $tableData = $this->tableDateIncomingArray();
        foreach ($posts as $post) {
            $this->validateData($post['value'], $post['key'], 'required');
            switch ($post['key']) {
                case 'rowToUpdate':
                    $rowToUpdate = (int) $post['value'];
                    break;
                case 'NameofIncome':
                    $tableData['nameofIncome'] = (String) $post['value'];
                    $i++;
                    break;
                case 'TypeofIncome':
                    $tableData['typeofIncome'] = (String) $post['value'];
                    $i++;
                    break;
                case 'FrequencyofIncome':
                    $tableData['frequencyofIncome'] = (String) $post['value'];
                    $i++;
                    break;
                case 'AmountofIncome':
                    $tableData['amountofIncome'] = (String) $post['value'];
                    $i++;
                    break;
            }
            if ($i % 4 == 0 && $i != 0) {
                if ($rowToUpdate == 0) {
                    $incoming_data_table = new incoming_data_table();
                    $incoming_data_table->nameofIncome = $tableData['nameofIncome'];
                    $incoming_data_table->typeofIncome = $tableData['typeofIncome'];
                    $incoming_data_table->frequencyofIncome = $tableData['frequencyofIncome'];
                    $incoming_data_table->amountofIncome = $tableData['amountofIncome'];
                    $incoming_data_table->budgetMonthYear = $budgetMonthYear;
                    $incoming_data_table->user_id = $Request->user()->id;
                    $incoming_data_table->name = $budgetName;
                    $incoming_data_table->save();
                } else {
                    DB::table('incoming_data_table')
                        ->where('id', '=', $rowToUpdate)
                        ->update($tableData);
                }
                $i = 0;
                $rowToUpdate = 0;
                $tableData = $this->tableDateIncomingArray();
            }
        }
        $data = [
            'status' => 200,
            'message' => 'Edit Income Info saved successfully',
            'i' => $i,
            'rowToUpdate' => $rowToUpdate,
        ];
        return response()->json($data);
    }

    public function saveEditOutgoingInfo(Request $Request)
    {
        Log::info(
            'submitController:saveEditOutgoingInfo:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $posts = $Request->all();
        $i = 0;
        $rowToUpdate = 0;
        $budgetMonthYear = $posts[0]['value'];
        $budgetName = $posts[1]['value'];
        $tableData = $this->tableDateOutgoingArray();
        foreach ($posts as $post) {
            $this->validateData($post['value'], $post['key'], 'required');
            switch ($post['key']) {
                case 'rowToUpdate':
                    $rowToUpdate = (int) $post['value'];
                    break;
                case 'NameofOutgoing':
                    $tableData['nameofOutgoing'] = (String) $post['value'];
                    $i++;
                    break;
                case 'TypeofOutgoing':
                    $tableData['typeofOutgoing'] = (String) $post['value'];
                    $i++;
                    break;
                case 'FrequencyofOutgoing':
                    $tableData['frequencyofOutgoing'] = (String) $post['value'];
                    $i++;
                    break;
                case 'AmountofOutgoing':
                    $tableData['amountofOutgoing'] = (String) $post['value'];
                    $i++;
                    break;
                case 'DueDate':
                    $tableData['dueDate'] = (String) $post['value'];
                    $i++;
                    break;
                case 'DatePaid':
                    $tableData['datePaid'] = (String) $post['value'];
                    $i++;
                    break;
            }
            if ($i % 6 == 0 && $i != 0) {
                if ($rowToUpdate == 0) {
                    $outgoing_data_table = new outgoing_data_table();
                    $outgoing_data_table->nameofOutgoing = $tableData['nameofOutgoing'];
                    $outgoing_data_table->typeofOutgoing = $tableData['typeofOutgoing'];
                    $outgoing_data_table->frequencyofOutgoing = $tableData['frequencyofOutgoing'];
                    $outgoing_data_table->amountofOutgoing = $tableData['amountofOutgoing'];
                    $outgoing_data_table->dueDate = $tableData['dueDate'];
                    $outgoing_data_table->datePaid = $tableData['datePaid'];
                    $outgoing_data_table->budgetMonthYear = $budgetMonthYear;
                    $outgoing_data_table->user_id = $Request->user()->id;
                    $outgoing_data_table->name = $budgetName;
                    $outgoing_data_table->save();
                } else {
                    DB::table('outgoing_data_table')
                        ->where('id', '=', $rowToUpdate)
                        ->update($tableData);
                }
                $i = 0;
                $rowToUpdate = 0;
                $tableData = $this->tableDateOutgoingArray();
            }
        }
        $data = [
            'status' => 200,
            'message' => 'saveEditOutgoingInfo saved successfully',
        ];
        return response()->json($data);
    }

    public function deleteRow(Request $Request)
    {
        Log::info(
            'submitController:deleteRow:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $posts = $Request->all();
        $rowToDelete = (int) $posts['rowToDelete'];
        $tableName = (string) $posts['tableName'];
        DB::table($tableName)
            ->where('id', '=', $rowToDelete)
            ->delete();
        $data = [
            'status' => 200,
            'message' => 'Row deleted successfully',
        ];
        return response()->json($data);
    }

    public function saveProfileImage(Request $Request)
    {
        Log::info(
            'submitController:saveProfileImage:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        $uploads_dir = 'profilepictures/';
        $posts = $Request->all();
        $profilePicture = (string) $posts['profilePicture'];
        $tmp_name = time() . '.' . $Request->file('profilePicture')->getClientOriginalExtension();
        $Request->file('profilePicture')->storeAs($uploads_dir, $tmp_name, 'azure');
        DB::table('users')
            ->where('id', '=', $Request->user()->id)
            ->update(['profile_picture' => $profilePicture]);
        $data = [
            'message' => 'Saved profile picture successfully',
            'profile_picture' => $tmp_name,
        ];
        return response()->json($data);
    }

    public function deleteProfileImage(Request $Request)
    {
        Log::info(
            'submitController:deleteProfileImage:callFunction',
            [
                'post' => $Request->all(),
            ]
        );
        DB::table('users')
            ->where('id', '=', $Request->user()->id)
            ->update(['profilePicture' => '']);
        $data = [
            'status' => 200,
            'message' => 'Profile picture deleted successfully',
        ];
        return response()->json($data);
    }

    public function importCsv(Request $Request)
    {
        try {
            $this->validateData($Request, 'import-csv-uploader', 'required|file|mimes:csv,txt|max:2048');
            Log::info(
                'submitController:importCsv:callFunction',
                [
                    'post' => $Request->all(),
                ]
            );
            Artisan::call('email:send-budget-import-ready-for-review-notification');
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
}

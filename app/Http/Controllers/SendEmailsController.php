<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class SendEmailsController extends Controller
{
    /**
     * Summary of createExportBudgetCSV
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
     * Summary of downloadExport
     * @param mixed $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadExport($filename)
    {
        $file_path = storage_path("app\private\user_docs\\") . $filename;
        return response()->download($file_path);
    }

}

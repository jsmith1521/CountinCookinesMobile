<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEmailFromApp;
use App\Mail\SendEmailFromWebsiteMail;
use Illuminate\Support\Facades\Log;

class SendEmailsController extends Controller
{
    /**
     * Summary of createExportBudgetCSV
     * @param Request $Request
     */
    public function createExportBudgetCSV(Request $Request)
    {
        try {
            Log::info('email:send-budget-export-ready-for-review-notification:callFunction');
            Artisan::call('email:send-budget-export-ready-for-review-notification');
            $data = [
                'status' => 200,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::info('email:send-budget-export-ready-for-review-notification:error', ['error' => $e->getResponse()]);
            $e->getResponse();
            $data = [
                'status' => 100,
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }


    /**
     * Summary of sendEmailFromApp
     * @param Request $Request
     */
    public function sendEmailFromApp(Request $Request)
    {
        if(config('app.VITE_APP_MAIL_API_KEY') == $Request->input('accessKey')){
            try {
                Log::info('email:sendEmailFromApp:callFunction');
                Mail::to(config('app.to'))->send(new SendEmailFromApp($Request));
                $data = [
                    'status' => 200,
                ];
            } catch (\Exception $e) {
                Log::info('email:sendEmailFromApp:error', ['error' => $e->getMessage()]);
                $data = [
                    'status' => 100,
                    'message' => 'ERROR: ' . $e->getMessage(),
                ];
            }
            return response()->json($data);
        }
        $data = [
            'status' => 500,
            'message' => 'ERROR: no key found',
        ];
        return response()->json($data);
    }

    /**
     * Summary of sendEmailFromWebsite
     * @param Request $Request
     */
    public function sendEmailFromWebsite(Request $Request)
    {
        if(config('app.VITE_APP_MAIL_API_KEY') == $Request->input('accessKey')){
            try {
                Log::info('email:sendEmailFromWebsite:callFunction');
                Mail::to(config('app.to'))->send(new SendEmailFromWebsiteMail($Request));
                $data = [
                    'status' => 200,
                ];
            } catch (\Exception $e) {
                Log::info('email:sendEmailFromWebsite:error', ['error' => $e->getMessage()]);
                $data = [
                    'status' => 100,
                    'message' => 'ERROR: ' . $e->getMessage(),
                ];
            }
            return response()->json($data);
        }
        $data = [
            'status' => 500,
            'message' => 'ERROR: no key found',
        ];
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

    public function verificationNotice(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect('/Dashboard');
    }

    public function sendEmailVerificationNotification(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', $request->user()->sendEmailVerificationNotification());
    }
}

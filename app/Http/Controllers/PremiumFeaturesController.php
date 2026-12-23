<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Webhook;
use App\Models\User;
use Inertia\Inertia;
use App\Events\ProcessPlaidWebhook;


class PremiumFeaturesController extends Controller
{

    /**
     * Summary of showPremiumFeaturesPaymentPage
     * @param Request $request
     * @return \Inertia\Response
     */
    public function showPremiumFeaturesPaymentPage(Request $request)
    {
        return Inertia::render('premium_features/PremiumFeaturesPaymentPage');
    }
    
    /**
     * Summary of showSavingsToolPredictorPage
     * @param Request $request
     * @return \Inertia\Response
     */
    public function showSavingsToolPredictorPage(Request $request)
    {
        return Inertia::render('premium_features/SavingsToolPredictorPage');
    }
    /**
     * Summary of showPremiumFeaturesDashboard
     * @param Request $request
     * @param mixed $institutionId
     * @return \Inertia\Response
     */
    public function showPremiumFeaturesDashboard(Request $request, $institutionId)
    {
        Log::info('render page', ['institutionId' => $institutionId]);
        return Inertia::render('premium_features/PremiumFeaturesDashboard', [
            'institutionId' => $institutionId
        ]);
    }
    
    /**
     * Summary of showPremiumFeaturesConnectionPage
     * @param Request $request
     * @return \Inertia\Response
     */
    public function showPremiumFeaturesConnectionPage(Request $request)
    {
        return Inertia::render('premium_features/PremiumFeaturesConnectionPage');
    }

    /**
     * Proceess Premium Features Payments
     * @param Request $request
    * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function createCheckoutSession(Request $request): \Illuminate\Http\JsonResponse
    {
        Stripe::setApiKey(config('app.stripe_secret'));
        Log::channel('stripe')->info(
            'PremiumFeaturesController:createCheckoutSession:callQuery',
            [
                'post' => $request->all(),
            ]
        );

        $priceId = $request->input('price_id') == "month" ? config('app.stripe_monthly_price_id') : config('app.stripe_annual_price_id');
        $session = Session::create([
            'mode' => 'subscription',
            'customer_email' => $request->user()?->email,
            'line_items' => [
                [
                    'price' => $priceId,
                    'quantity' => 1,
                    
                ],
            ],
            'subscription_data' => [
                'trial_period_days' => 7,
            ],
            'success_url' => url('/premiumFeatures/PremiumFeaturesConnectionPage') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url('/pricing'),
        ]);

        return response()->json([
            'url' => $session->url,
        ]);
    }

    /**
     * Handle Stripe Webhook
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleStripeWebhook(Request $request)
    {
        Stripe::setApiKey(config('app.stripe_secret'));
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('app.stripe_webhook_secret');
        try {
            Log::channel('stripe')->info(
                'PremiumFeaturesController:handleStripeWebhook:callQuery',
                [
                    'post' => $request->all(),
                ]
            );
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            Log::channel('stripe')->error(
                'PremiumFeaturesController:handleWebhook:Error',
                [
                    'error' => $e->getMessage(),
                ]
            );
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $data = $event->data->object;
            $user = User::where('email', '=', $data->customer_email)->first();
            if ($user) {
                $user->is_premium_user = true;
                $user->stripe_id = $data->customer;
                $user->stripe_subscription_id = $data->subscription;
                $user->stripe_subscription_status = 'trial'; 
                $user->trial_starts_at = now();
                $user->trial_ends_at = now()->addDays(7);
                $user->save();
            }
            $status = 'success';
            $message = 'User started a free trial successfully.';
            $status_code = 200;
        }

        if($event->type === 'invoice.paid') {
            $data = $event->data->object;
            $user = User::where('email', '=', $data->customer_email)->first();
            if ($user) {
                $user->is_premium_user = true;
                $user->stripe_id = $data->customer;
                $user->stripe_subscription_id = $data->subscription;
                $user->stripe_subscription_status = 'active';
                $user->premium_subscription_start_date = \Carbon\Carbon::createFromTimestamp(
                    $data->period_start
                );
                $user->premium_subscription_end_date = \Carbon\Carbon::createFromTimestamp(
                    $data->period_end
                );
                $user->trial_ends_at = null;
                $user->trial_starts_at = null;
                $user->save();
            }
            $status = 'success';
            $message = 'User premium status added successfully.';
            $status_code = 200;
        }

        if ($event->type === 'invoice.payment_failed') {
            $invoice = $event->data->object;
            $user = User::where('email', '=', $invoice->customer_email)->first();
            if ($user) {
                $user->stripe_subscription_status = 'payment_failed';
                $user->save();
            }
            $errorMessage = $invoice->billing_reason; // You can also get the error message from the invoice object
            $status = 'error';
            $message = $errorMessage;
            $status_code = 400;
        }

        if ($event->type === 'customer.subscription.updated') {
            $subscription = $event->data->object;
            $user = User::where('stripe_id', '=', $subscription->customer)->first();
            if ($user) {
                $user->is_premium_user = $subscription->status === 'active';
                $user->premium_subscription_start_date = \Carbon\Carbon::createFromTimestamp(
                    $subscription->start_date
                );
                $user->premium_subscription_end_date = \Carbon\Carbon::createFromTimestamp(
                    $subscription->ended_at
                );
                $user->stripe_subscription_id = $subscription->id;
                $user->trial_starts_at = \Carbon\Carbon::createFromTimestamp(
                    $subscription->trial_start
                );
                $user->trial_ends_at = \Carbon\Carbon::createFromTimestamp(
                    $subscription->trial_end
                );
                $user->stripe_subscription_status = $subscription->status;
                $user->stripe_subscription_interval = $subscription->plan->interval;
                $user->save();
            }
            $status = 'success';
            $message = 'User premium subscription updated successfully.';
            $status_code = 200;
        }

        if($event->type === 'customer.subscription.deleted') {
            $subscription = $event->data->object;
            $user = User::where('stripe_id', '=', $subscription->customer)->first();
            if ($user) {
                $user->is_premium_user = false;
                $user->trial_starts_at = null;
                $user->trial_ends_at = null;
                $user->stripe_subscription_status = 'inactive';
                $user->stripe_subscription_interval = null;
                $user->save();
            }
            $status = 'success';
            $message = 'User premium cancelled successfully.';
            $status_code = 200;
        }
        if(isset($status) && isset($message) && isset($status_code)){
            return response()->json(['status' => $status, 'message' => $message], $status_code);
        }
        return response()->json(['status' => 'success', 'message' => 'Event received.'], 200);
    }

    /**
     * Proceess Premium Features Payments
     * @param Request $Request
     */
    public function createLinkToken(Request $Request)
    {
        try {
            Log::channel('plaid')->info(
                'PremiumFeaturesController:createLinkToken:callLinkToken',
                [
                    'post' => $Request->all(),
                ]
            );
            $user = (object) [
                'client_user_id' => (string) $Request->user()->id,
            ];
            $endpoint = "https://production.plaid.com/link/token/create";
            $response = Http::acceptJson()->post($endpoint, (object) [
                'client_id' => config('app.plaid_client_id'),
                'secret' => config('app.plaid_secret_prod'),
                'client_name' => 'Countin Cookies',
                'user' => $user,
                'products' => ["transactions"],
                'country_codes' => ["US"],
                'language' => 'en',
            ]);
            $statusCode = $response->status();
            $content = json_decode($response->body(), true);
            $data = [
                'statusCode' => $statusCode,
                'content' => $content,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::channel('plaid')->info(
                'PremiumFeaturesController:createUpdateLinkToken:Error',
                [
                    'error' => $e->getResponse(),
                ]
            );
            $data = [
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Get Public Access Token
     * @param Request $Request
     */
    public function getPublicAccessToken(Request $Request)
    {
        try {
            Log::channel('plaid')->info(
                'PremiumFeaturesController:getPublicAccessToken:callLinkToken',
                [
                    'post' => $Request->all(),
                ]
            );
            $endpoint = "https://production.plaid.com/item/public_token/exchange";
            $response = Http::acceptJson()->post($endpoint, (object) [
                'client_id' => config('app.plaid_client_id'),
                'secret' => config('app.plaid_secret_prod'),
                'public_token' => $Request->input('public_token'),
            ]);
            $statusCode = $response->status();
            $content = json_decode($response->body(), true);
            $iv = $this->getIV();
            $access_token = $this->encryptData($content['access_token'], $iv);
            $institution_name = $this->encryptData($Request->input('metadata')['institution']['name'], $iv);
            // Log::channel('plaid')->info(
            //     'PremiumFeaturesController:getPublicAccessToken:user_access_tokens:callQuery',
            //     [
            //         'post' => $Request->all(),
            //     ]
            // );
            // $doesExist = DB::table('user_access_tokens')
            //     ->where('user_id', '=', $Request->user()->id)
            //     ->where('institution_id', '=', $Request->input('metadata')['institution']['institution_id'])
            //     ->exists();
            // dd($Request->input('requiresUpdate'));   
            // if($doesExist && !$Request->input('requiresUpdate')){
            //     return response()->json([
            //         'statusCode' => 500,
            //         'message' => 'ERROR: Already connected to this Institute',
            //     ]);
            // }
            Log::channel('plaid')->info(
                'PremiumFeaturesController:getPublicAccessToken:user_access_tokens:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
            DB::table('user_access_tokens')->updateOrInsert([
                'user_id' => $Request->user()->id,
                'institution_id' => $Request->input('metadata')['institution']['institution_id'],
                'institution_name' => base64_encode($institution_name),
                'access_token' => base64_encode($access_token),
                'iv' => base64_encode($iv),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $data = [
                'statusCode' => $statusCode,
                'institution_id' => $Request->input('metadata')['institution']['institution_id'],
                'institution_name' => $Request->input('metadata')['institution']['name'],
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::channel('plaid')->error(
                'PremiumFeaturesController:getPublicAccessToken:Error',
                [
                    'error' => $e->getResponse(),
                ]
            );
            $data = [
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Summary of handlePlaidWebhooks
     * @param Request $Request
    * @return \Illuminate\Http\JsonResponse
     */
    public function handlePlaidWebhooks(Request $Request): \Illuminate\Http\JsonResponse{
        Log::channel('plaid')->info(
            'PremiumFeaturesController:handlePlaidWebhooks:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
        Cache::store('file')->put('plaid_event', $Request->all(), 60);

        $type = $Request->input('webhook_type');
        $code = $Request->input('webhook_code');
        // BALANCE WEBHOOK
        // ---------------------------------------------------------
        if ($type === 'BALANCE') {

            // Tell frontend: "Balances changed — refresh now"
            event(new ProcessPlaidWebhook([
                'event' => 'balance.updated',
                'account_ids' => $Request->input('account_ids', []),
            ]));

            return response()->json([
                'status' => 'received',
                'action' => 'refresh_balance',
            ]);
        }

        // ---------------------------------------------------------
        // TRANSACTIONS WEBHOOK
        // ---------------------------------------------------------
        if ($type === 'TRANSACTIONS') {

            event(new ProcessPlaidWebhook([
                'event' => 'transactions.updated',
                'new' => $Request->input('new_transactions', 0),
                'updated' => $Request->input('updated_transactions', 0),
                'removed' => $Request->input('removed_transactions', []),
                'account_ids' => $Request->input('account_ids', []),
            ]));

            return response()->json([
                'status' => 'received',
                'action' => 'refresh_transactions',
            ]);
        }

        // ---------------------------------------------------------
        // ITEM WEBHOOK (login required, errors, etc.)
        // ---------------------------------------------------------
        if ($type === 'ITEM') {

            event(new ProcessPlaidWebhook([
                'event' => 'item.status',
                'code' => $code,
                'item_id' => $Request->input('item_id'),
                'error' => $Request->input('error'),
            ]));

            return response()->json([
                'status' => 'received',
                'action' => 'item_status_update',
            ]);
        }

        // ---------------------------------------------------------
        // TRANSFER WEBHOOK (ACH transfers, internal transfers)
        // ---------------------------------------------------------
        if ($type === 'TRANSFER') {

            event(new ProcessPlaidWebhook([
                'event' => 'transfer.updated',
                'transfer_id' => $Request->input('transfer_id'),
                'account_id' => $Request->input('account_id'),
                'status' => $Request->input('status'),
            ]));

            return response()->json([
                'status' => 'received',
                'action' => 'refresh_transfer',
            ]);
        }

        // ---------------------------------------------------------
        // FALLBACK — unknown webhook type
        // ---------------------------------------------------------
        event(new ProcessPlaidWebhook([
            'event' => 'unknown.webhook',
            'payload' => $Request->all(),
        ]));

        return response()->json(['status' => 'received']);
    }

    /**
     * Get a Connected Token
     * @param Request $Request
     */
    public function getConnectedToken(Request $Request)
    {
        try {
            Log::info(
                'PremiumFeaturesController:getConnectedToken:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
            $returnedData = $this->getUserAccessTokenTableData($Request);
            $returnedData->institution_name = $this->decryptData($returnedData->institution_name, $returnedData->iv);
            $data = [
                'statusCode' => 200,
                'content' => $returnedData,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::info(
                'PremiumFeaturesController:getConnectedToken:Error',
                [
                    'error' => $e->getResponse(),
                ]
            );
            $data = [
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Get Connected Tokens
     * @param Request $Request
     */
    public function getConnectedTokens(Request $Request)
    {
        try {
            Log::info(
                'PremiumFeaturesController:getConnectedTokens:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
            $tokenData = DB::table('user_access_tokens')
                ->where('user_id', '=',  $Request->user()->id)
                ->get();
            foreach ($tokenData as $token) {
                $token->institution_name = $this->decryptData($token->institution_name, $token->iv);
            }
            $data = [
                'statusCode' => 200,
                'content' => $tokenData,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::info(
                'PremiumFeaturesController:getConnectedTokens:Error',
                [
                    'error' => $e->getResponse(),
                ]
            );
            $data = [
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Delete a Connected Token
     * @param Request $Request
     */
    public function deleteConnection(Request $Request){
        try {
            $institution_id = $Request->input('institution_id') ?? '';
            Log::channel('plaid')->info(
                'PremiumFeaturesController:deleteConnection:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
            $data = DB::table('user_access_tokens')
                ->where('user_id', '=', $Request->user()->id)
                ->where('institution_id', '=', $institution_id)
                ->get();
            $access_token = $this->decryptData($data[0]->access_token, $data[0]->iv);
            Log::channel('plaid')->info(
                'PremiumFeaturesController:deleteConnection:callLink',
                [
                    'post' => $Request->all(),
                ]
            );
            $endpoint = "https://production.plaid.com/item/remove";
            $response = Http::acceptJson()->post($endpoint, [
                'client_id' => config('app.plaid_client_id'),
                'secret' => config('app.plaid_secret_prod'),
                'access_token' => $access_token,
            ]);
            if($response->json('request_id')){
                Log::channel('plaid')->info(
                    'PremiumFeaturesController:getConnectedData:user_access_tokens:callQuery',
                    [
                        'post' => $Request->all(),
                    ]
                );
                $deleted = DB::table('user_access_tokens')
                ->where('user_id', '=',  $Request->user()->id)
                ->where('institution_id', '=',  $Request->input('institution_id'))
                ->delete();
                $data = [
                    'statusCode' => 200,
                    'content' => $deleted,
                ];
            }
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::channel('plaid')->error(
                'PremiumFeaturesController:deleteConnection:error',
                [
                    'post' => $Request->all(),
                ]
            );
            $data = [
                'statusCode' => 500,
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Get Connected Data
     * @param Request $Request
     */
    public function getConnectedData(Request $Request)
    {
        Log::channel('plaid')->info(
            'PremiumFeaturesController:getConnectedData:callQuery',
            [
                'post' => $Request->all(),
            ]
        );
        try {
            $depositTotal = 0;
            $accountIdArray = [];
            $data = $this->getUserAccessTokenTableData($Request);
            $access_token = $this->decryptData($data[0]->access_token, $data[0]->iv);
            $institution_name = $this->decryptData($data[0]->institution_name, $data[0]->iv);
            $institution_id = $data[0]->institution_id;
            $capabilities = $this->GetCapabilitiesData('institutions/get_by_id', $institution_id);
            $accounts = $this->GenericGetData('accounts/get', $access_token);
            foreach($accounts['content']['accounts'] as $row){
                $accountIdArray[] = $row['account_id'];
            }
            Cache::store('file')->put("account_ids_{$Request->user()->id}", $accountIdArray, 3600);
            $accountsBalance = $this->GenericGetData('accounts/balance/get', $access_token, $accountIdArray);
            $accountsBalanceStatusCode = $accountsBalance['statusCode'];
            $accountsBalanceContent = $accountsBalance['content'];
            // add to function
            if (isset($accountsBalanceContent['accounts'])) {
                usort($accountsBalanceContent['accounts'], function ($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
            }
            foreach ($accountsBalanceContent['accounts'] as $acct) {
                if (in_array($acct['type'], ['depository', 'cd'])) {
                    $depositTotal += $acct['balances']['current'] ?? 0;
                }
            }

            $transactions = $this->GenericGetData('transactions/sync', $access_token);
            $transactionsStatusCode = $transactions['statusCode'];
            $transactionsContent = $transactions['content'];
// add to new function
            $incomeTx = array_filter($transactionsContent['added'], function ($tx) {
                return isset($tx['personal_finance_category']['detailed'])
                    && str_starts_with($tx['personal_finance_category']['detailed'], 'INCOME_');
            });
            $incomeGroups = [];

            foreach ($incomeTx as $tx) {
                $merchant = $tx['merchant_name'] ?? $tx['name'];
                $norm = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $merchant));

                $incomeGroups[$norm][] = $tx;
            }
            $recurringIncome = [];

            foreach ($incomeGroups as $merchant => $txs) {
                if (count($txs) < 2)
                    continue; // only need 2 paychecks

                $dates = array_column($txs, 'date');
                sort($dates);

                // detect cadence
                $diff = (new DateTime($dates[1]))->diff(new DateTime($dates[0]))->days;

                // $cadence = null;
                if ($diff >= 0 && $diff <= 7)
                    $cadence = 'weekly';
                if ($diff >= 12 && $diff <= 16)
                    $cadence = 'biweekly';
                if ($diff >= 27 && $diff <= 33)
                    $cadence = 'monthly';

                if (!$cadence)
                    continue;

                // average amount
                $amounts = array_column($txs, 'amount');
                $avgAmount = array_sum($amounts) / count($amounts);

                $inflow_streams[] = [
                    'merchant' => $txs[0]['merchant_name'] ?? $txs[0]['name'],
                    'amount' => $avgAmount,
                    'cadence' => $cadence,
                    'last_date' => end($dates),
                    'next_date' => date('Y-m-d', strtotime(end($dates) . " +1 $cadence")),
                    // 'account_name' => $this->getAccountName($accountsContent, $txs[0]),
                    'transactions' => $txs,
                    'category' => $txs[0]['personal_finance_category']['detailed']
                        ?? $txs[0]['personal_finance_category']['detailed']
                        ?? 'Unknown',
                    'is_active' => $this->isStreamActive(end($dates), $cadence),
                ];
            }

// add to a function
            $outflowTx = array_filter($transactionsContent['added'], function ($tx) {
                // must be negative
                if ($tx['amount'] >= 0)
                    return false;

                // exclude income categories
                $detailed = $tx['personal_finance_category']['detailed'] ?? '';
                if (str_starts_with($detailed, 'INCOME_'))
                    return false;
                if (str_starts_with($detailed, 'LOAN_DISBURSEMENTS_'))
                    return false;
                if (str_starts_with($detailed, 'TRANSFER_IN_'))
                    return false;

                return true;
            });

            $outflowGroups = [];

            foreach ($outflowTx  as $tx) {
                $merchant = $tx['merchant_name'] ?? $tx['name'];
                $norm = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $merchant));

                $outflowGroups[$norm][] = $tx;
            }
            $recurringBills = [];

            foreach ($outflowGroups as $merchant => $txs) {
                if (count($txs) < 2)
                    continue;

                // Sort by date
                usort($txs, function ($a, $b) {
                    return strtotime($a['date']) <=> strtotime($b['date']);
                });

                // Extract dates + amounts
                $dates = array_column($txs, 'date');
                $amounts = array_column($txs, 'amount');

                // ---- Calculate ALL intervals ----
                $intervals = [];
                for ($i = 1; $i < count($dates); $i++) {
                    $d1 = new DateTime($dates[$i - 1]);
                    $d2 = new DateTime($dates[$i]);
                    $intervals[] = $d1->diff($d2)->days;
                }

                $avg = array_sum($intervals) / count($intervals);

                // ---- Detect cadence ----
                $cadence = null;

                if ($avg >= 6 && $avg <= 8) {
                    $cadence = 'weekly';
                } elseif ($avg >= 12 && $avg <= 16) {
                    $cadence = 'biweekly';
                } elseif ($avg >= 27 && $avg <= 33) {
                    $cadence = 'monthly';
                } elseif ($avg >= 85 && $avg <= 95) {
                    $cadence = 'quarterly';
                } elseif ($avg >= 360 && $avg <= 370) {
                    $cadence = 'yearly';
                }

                if (!$cadence)
                    continue;

                // ---- Amount tolerance ±10% ----
                $min = min($amounts);
                $max = max($amounts);

                if ($min < 20) {
                    if (abs($max - $min) > 3)
                        continue; // $3 wiggle room
                } 
                // else {
                //     if (abs($max - $min) > ($min * 0.30))
                //         continue;
                // }

                // ---- Build recurring bill ----
                $first = $txs[0];
                $lastDate = max($dates);

                $outflow_streams[] = [
                    'merchant' => $first['merchant_name'] ?? $first['name'],
                    'amount' => abs(array_sum($amounts) / count($amounts)),
                    'cadence' => $cadence,
                    'last_date' => $lastDate,
                    'next_date' => date('Y-m-d', strtotime("$lastDate +$avg days")),
                    'account_id' => $first['account_id'],
                    'account_name' => $this->getAccountName($accountsContent, $first['account_id']),
                    'category' => $first['personal_finance_category']['detailed']
                        ?? $first['category'][0]
                        ?? 'Unknown',
                    'is_active' => $this->isStreamActive($lastDate, $cadence),
                    'transactions' => $txs
                ];
            }
            $transactionsRecurring['inflow_streams'] = $inflow_streams ?? [];
            $transactionsRecurring['outflow_streams'] = $outflow_streams ?? [];
            if(in_array('liabilities', $capabilities['content']['institution']['products'])){
                $liabilities = $this->GenericGetData('liabilities/get', $access_token);
                $liabilitiesStatusCode = $liabilities['statusCode'];
                $liabilitiesContent = $liabilities['content'];
            }
            if(in_array('liabilities', $capabilities['content']['institution']['products'])){
                $investmentsHoldings = $this->GenericGetData('investments/holdings/get', $access_token);
                $investmentsHoldingsStatusCode = $investmentsHoldings['statusCode'];
                $investmentsHoldingsContent = $investmentsHoldings['content'];
                $investmentsTransactions = $this->GenericGetData('investments/transactions/get', $access_token);
                $investmentsTransactionsStatusCode = $investmentsTransactions['statusCode'];
                $investmentsTransactionsContent = $investmentsTransactions['content'];
                $investmentsRefresh = $this->GenericGetData('investments/refresh', $access_token);
                $investmentsRefreshStatusCode = $investmentsRefresh['statusCode'];
                $investmentsRefreshContent = $investmentsRefresh['content'];
            }
            $instituteInsight = $this->getInsight($transactionsContent);
            $data = [
                'accountsStatusCode' => $accountsBalanceStatusCode,
                'accounts' => $accountsBalanceContent,
                'transactionsStatusCode' => $transactionsStatusCode,
                'transactions' => $transactionsContent,
                'transactionsRecurring' => $transactionsRecurring,
                'liabilitiesStatusCode' => $liabilitiesStatusCode ?? [],
                'liabilitiesContent' => $liabilitiesContent ?? [],
                'investmentsHoldingsContent' => $investmentsHoldingsContent ?? [],
                'investmentsHoldingsStatusCode' => $investmentsHoldingsStatusCode ?? [],
                'investmentsTransactionsContent' => $investmentsTransactionsContent ?? [],
                'investmentsTransactionsStatusCode' => $investmentsTransactionsStatusCode ?? [],
                'investmentsRefreshContent' => $investmentsRefreshContent ?? [],
                'investmentsRefreshStatusCode' => $investmentsRefreshStatusCode ?? [],
                'instituteInsight' => $instituteInsight,
                'institution_name' => $institution_name,
                'institution_id' => $institution_id,
                'institutionLogo' => $capabilities['content']['institution']['logo'],
                'accountsDepositTotal' => $depositTotal,
            ];
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            Log::channel('plaid')->error(
                'PremiumFeaturesController:getConnectedData:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
            $data = [
                'message' => 'ERROR: ' . $e->getResponse(),
            ];
        }
        return response()->json($data);
    }

    /**
     * Generic Get Data
     * @param string $url_endpoint
     * @param string $access_token
     */
    public function GenericGetData($url_endpoint, $access_token, $account_ids = null)
    {
        $prams = [];
        Log::channel('plaid')->error(
            'PremiumFeaturesController:getConnectedData:callLink',
            [
                'endpoint' => $url_endpoint,
            ]
        );
        $endpoint = "https://production.plaid.com/" . $url_endpoint;
        $prams['client_id'] = config('app.plaid_client_id');
        $prams['secret'] = config('app.plaid_secret_prod');
        $prams['access_token'] = $access_token;
        if ($url_endpoint === 'accounts/balance/get') {
            $prams['options'] = [
                "account_ids" => $account_ids,
            ];
        }
        if ($url_endpoint === 'transactions/sync') {
            $prams['count'] = 500;
        }
        if($url_endpoint === 'investments/transactions/get'){
            $prams['end_date'] = \Carbon\Carbon::now()->format('Y-m-d');
            $prams['start_date'] = \Carbon\Carbon::now()->subYear()->format('Y-m-d');
            $prams['options'] = [
                "count" => 500,
                "offset"=> 100
            ];
        }
        $response = Http::acceptJson()->post($endpoint, (object) $prams);
        $statusCode = $response->status();
        $content = json_decode($response->body(), true);
        return [
            'statusCode' => $statusCode,
            'content' => $content,
        ];
    }

    /**
     * Summary of isStreamActive
     * @param mixed $lastDate
     * @param mixed $cadence
     * @return bool
     */
    function isStreamActive($lastDate, $cadence)
    {
        $last = new DateTime($lastDate);
        $now = new DateTime();

        $daysSince = $now->diff($last)->days;

        if ($cadence === 'weekly' && $daysSince <= 8)
            return true;
        if ($cadence === 'biweekly' && $daysSince <= 21)
            return true;
        if ($cadence === 'monthly' && $daysSince <= 40)
            return true;

        return false;
    }

    /**
     * Summary of GetCapabilitiesData
     * @param mixed $url_endpoint
     * @param mixed $institution_id
     * @return array{content: mixed, statusCode: int}
     */
    public function GetCapabilitiesData($url_endpoint, $institution_id)
    {
        $prams = [];
        Log::channel('plaid')->error(
            'PremiumFeaturesController:GetCapabilitiesData:callLink',
            [
                'endpoint' => $url_endpoint,
            ]
        );
        $endpoint = "https://production.plaid.com/" . $url_endpoint;
        $prams['institution_id'] = $institution_id;
        $prams['country_codes'] = ["US"];
        $prams['client_id'] = config('app.plaid_client_id');
        $prams['secret'] = config('app.plaid_secret_prod');
        $prams['options'] = [
            "include_optional_metadata" => true
        ];
        $response = Http::acceptJson()->post($endpoint, (object) $prams);
        $statusCode = $response->status();
        $content = json_decode($response->body(), true);
        return [
            'statusCode' => $statusCode,
            'content' => $content,
        ];
    }

    /**
     * Summary of normalizeMerchant
     * @param mixed $name
     * @return string
     */
    public function normalizeMerchant($name)
    {
        return strtolower(
            preg_replace('/[^a-zA-Z0-9]/', '', $name)
        );
    }

    /**
     * Summary of getAccountName
     * @param mixed $accounts
     * @param mixed $accountId
     */
    public function getAccountName($accounts, $accountId)
    {
        foreach ($accounts['accounts'] as $acct) {
            if (!empty($accountId['account_id']) && $acct['account_id'] === $accountId['account_id']) {
                return $acct['official_name']; // Checking, Savings, etc.
            }
            if (!empty($accountId) && $acct['account_id'] === $accountId) {
                return $acct['official_name']; // Checking, Savings, etc.
            }
        }
        return null;
    }

    /**
     * Summary of amountsConsistent
     * @param mixed $amounts
     * @return bool
     */
    public function amountsConsistent($amounts)
    {
        if (count($amounts) < 2)
            return false;

        $avg = array_sum($amounts) / count($amounts);

        foreach ($amounts as $amt) {
            if (abs($amt - $avg) > ($avg * 0.10)) {
                return false;
            }
        }

        return true;
    }


    /**
     * Summary of getInsight
     * @param mixed $transactionsContent
     * @return array{"avg_income_per_day": int, "avg_spent_per_day": int, "cashflow_forecast": array, "net_flow": int, "savings_rate": int, "spending_trend": array, "total_income": int, "total_spent": int, "transaction_count": int|array{"avg_income_per_day": mixed|TReturnType, "avg_spent_per_day": float|int, "cashflow_forecast": array, "net_flow": mixed|TReturnType, "savings_rate": float|int, "spending_trend": mixed, "total_income": mixed|TReturnType, "total_spent": mixed|TReturnType, "transaction_count": int}}
     */
    private function getInsight($transactionsContent)
    {
        $added = collect($transactionsContent['added'] ?? []);
        if ($added->count() === 0) {
            return [];
        }
        // Convert date strings → Carbon objects
        $added = $added->map(function ($tx) {
            $tx['date'] = \Carbon\Carbon::parse($tx['date']);
            return $tx;
        });
        // Group by account
        $institutions = $this->groupByInstitution($added, $transactionsContent['accounts']);
        $results = [];
        foreach ($institutions as $institution_id => $txs) {
            // Build date ranges
            $now = \Carbon\Carbon::now();
            $days30 = $now->copy()->subDays(30);
            $days60 = $now->copy()->subDays(60);
            $days90 = $now->copy()->subDays(90);
            // Filter windows
            $tx30 = $txs->filter(fn($tx) => $tx['date']->greaterThanOrEqualTo($days30));
            $tx60 = $txs->filter(fn($tx) => $tx['date']->greaterThanOrEqualTo($days60));
            $tx90 = $txs->filter(fn($tx) => $tx['date']->greaterThanOrEqualTo($days90));
            // Insight windows
            $insight30 = $this->buildInsightWindow($tx30);
            $insight60 = $this->buildInsightWindow($tx60);
            $insight90 = $this->buildInsightWindow($tx90);

            $lendScore = $this->calculateLendScore($tx90);

            // Category totals
            $cat30 = $this->categoryTotals($tx30);
            $cat60 = $this->categoryTotals($tx60);
            $cat90 = $this->categoryTotals($tx90);
            // Merchant totals
            $mer30 = $this->merchantTotals($tx30);
            $mer60 = $this->merchantTotals($tx60);
            $mer90 = $this->merchantTotals($tx90);
            // Drift
            $categoryDrift = [
                '30_to_60' => $this->calculateDrift($cat60, $cat30),
                '60_to_90' => $this->calculateDrift($cat90, $cat60),
                '30_to_90' => $this->calculateDrift($cat90, $cat30),
            ];
            $merchantDrift = [
                '30_to_60' => $this->calculateDrift($mer60, $mer30),
                '60_to_90' => $this->calculateDrift($mer90, $mer60),
                '30_to_90' => $this->calculateDrift($mer90, $mer30),
            ];
            // Store results per account
            $results = [
                '30_days' => $insight30,
                '60_days' => $insight60,
                '90_days' => $insight90,
                'category_drift' => $categoryDrift,
                'merchant_drift' => $merchantDrift,
                'lend_score' => $lendScore,
            ];
        }
        return $results;
    }

    /**
     * Summary of calculateLendScore
     * @param mixed $txs
     * @return array{"reason_codes": string[], score: float|array{"reason_codes": string[], score: int}}
     */
    private function calculateLendScore($txs)
    {
        if ($txs->count() === 0) {
            return [
                'score' => 0,
                'reason_codes' => ['NO_DATA']
            ];
        }

        // Separate income vs expenses
        $income = $txs->where('amount', '>', 0);
        $expenses = $txs->where('amount', '<', 0);

        // --- Income Stability ---
        $incomeAmounts = $income->pluck('amount')->values();
        $incomeAvg = $incomeAmounts->avg() ?: 0;
        $incomeVar = $this->variance($incomeAmounts);
        $incomeStability = $incomeAvg > 0
            ? max(0, 1 - ($incomeVar / max($incomeAvg, 1)))
            : 0;

        // --- Expense Stability ---
        $expenseAmounts = $expenses->pluck('amount')->map(fn($v) => abs($v))->values();
        $expenseAvg = $expenseAmounts->avg() ?: 0;
        $expenseVar = $this->variance($expenseAmounts);
        $expenseStability = $expenseAvg > 0
            ? max(0, 1 - ($expenseVar / max($expenseAvg, 1)))
            : 0;

        // --- Savings Rate ---
        $totalIncome = $incomeAmounts->sum();
        $totalExpenses = $expenseAmounts->sum();
        $savingsRate = $totalIncome > 0
            ? max(0, ($totalIncome - $totalExpenses) / $totalIncome)
            : 0;

        // --- Balance Trend (simple slope proxy) ---
        $daily = $txs->groupBy(fn($tx) => $tx['date']->format('Y-m-d'))
            ->map(fn($day) => $day->sum('amount'))
            ->values();

        $trend = 0;
        if ($daily->count() > 1) {
            $first = $daily->first();
            $last = $daily->last();
            $trend = ($last - $first) / max(abs($first), 1);
            $trend = max(0, min(1, ($trend + 1) / 2)); // normalize -1..1 → 0..1
        }

        // --- Risk Events (negative balances, overdrafts) ---
        $riskEvents = $txs->filter(fn($tx) => $tx['amount'] < -1000)->count(); // customize
        $riskPenalty = min(1, $riskEvents * 0.1);

        // --- Final Score ---
        $score =
            ($incomeStability * 25) +
            ($expenseStability * 25) +
            ($savingsRate * 20) +
            ($trend * 20) -
            ($riskPenalty * 10);

        $score = round(max(0, min(100, $score)));

        // --- Reason Codes ---
        $reasonCodes = [];
        if ($incomeStability < 0.4)
            $reasonCodes[] = 'LOW_INCOME_STABILITY';
        if ($expenseStability < 0.4)
            $reasonCodes[] = 'HIGH_EXPENSE_VOLATILITY';
        if ($savingsRate < 0.2)
            $reasonCodes[] = 'LOW_SAVINGS_RATE';
        if ($trend < 0.4)
            $reasonCodes[] = 'NEGATIVE_BALANCE_TREND';
        if ($riskPenalty > 0)
            $reasonCodes[] = 'RISK_EVENTS_DETECTED';
        if (empty($reasonCodes)) {
            $reasonCodes[] = 'STRONG_FINANCIAL_HEALTH';
        }

        return [
            'score' => $score,
            'reason_codes' => $reasonCodes,
        ];
    }

    /**
     * Summary of variance
     * @param \Illuminate\Support\Collection $values
     * @return float|int
     */
    private function variance(\Illuminate\Support\Collection $values)
    {
        $count = $values->count();
        if ($count === 0) {
            return 0;
        }

        $avg = $values->avg();
        $sumSq = $values->reduce(function ($carry, $v) use ($avg) {
            return $carry + pow($v - $avg, 2);
        }, 0);

        return $sumSq / $count;
    }

    private function groupByInstitution($transactions, $accountsMeta)
    {
        return $transactions->groupBy(function ($tx) use ($accountsMeta) {
            $accountId = $tx['account_id'];
            $account = collect($accountsMeta)->firstWhere('account_id', $accountId);
            return $account['institution_id'] ?? 'unknown';
        });
    }

    /**
     * Summary of buildInsightWindow
     * @param mixed $transactions
     * @return array{"avg_income_per_day": float|int, "avg_spent_per_day": float|int, "cashflow_forecast": array, "net_flow": mixed, "savings_rate": float|int, "spending_trend": mixed, "total_income": mixed, "total_spent": mixed, "transaction_count": mixed|array{"avg_income_per_day": int, "avg_spent_per_day": int, "cashflow_forecast": array, "net_flow": int, "savings_rate": int, "spending_trend": array, "total_income": int, "total_spent": int, "transaction_count": int}}
     */
    private function buildInsightWindow($transactions)
    {
        if ($transactions->count() === 0) {
            return [
                'total_spent' => 0,
                'total_income' => 0,
                'net_flow' => 0,
                'transaction_count' => 0,
                'avg_spent_per_day' => 0,
                'avg_income_per_day' => 0,
                'savings_rate' => 0,
                'cashflow_forecast' => [],
                'spending_trend' => [],
            ];
        }

        // Basic totals
        $totalSpent = $transactions->where('amount', '<', 0)->sum('amount');
        $totalIncome = $transactions->where('amount', '>', 0)->sum('amount');
        $netFlow = $transactions->sum('amount');

        // Date range
        $firstDate = $transactions->min('date');
        $lastDate = $transactions->max('date');
        $days = $firstDate->diffInDays($lastDate) ?: 1;

        // Averages
        $avgSpentPerDay = abs($totalSpent / $days);
        $avgIncomePerDay = ($totalIncome / $days);

        // Savings rate
        $savingsRate = $totalIncome > 0
            ? ($netFlow / $totalIncome)
            : 0;

        // Spending trend graph (daily totals)
        $spendingTrend = $this->buildSpendingTrend($transactions);

        // Cashflow forecast (next 30 days)
        $cashflowForecast = $this->buildCashflowForecast($avgIncomePerDay, $avgSpentPerDay);

        return [
            'total_spent' => $totalSpent,
            'total_income' => $totalIncome,
            'net_flow' => $netFlow,
            'transaction_count' => $transactions->count(),
            'avg_spent_per_day' => $avgSpentPerDay,
            'avg_income_per_day' => $avgIncomePerDay,
            'savings_rate' => $savingsRate,
            'spending_trend' => $spendingTrend,
            'cashflow_forecast' => $cashflowForecast,
        ];
    }

    /**
     * Summary of buildSpendingTrend
     * @param mixed $transactions
     */
    private function buildSpendingTrend($transactions)
    {
        return $transactions
            ->groupBy(fn($tx) => $tx['date']->format('Y-m-d'))
            ->map(fn($group) => $group->sum('amount'))
            ->sortKeys()
            ->map(fn($total) => round($total, 2));
    }

    /**
     * Summary of buildCashflowForecast
     * @param mixed $avgIncomePerDay
     * @param mixed $avgSpentPerDay
     * @return array{day: int, "projected_net": float[]}
     */
    private function buildCashflowForecast($avgIncomePerDay, $avgSpentPerDay)
    {
        $dailyNet = $avgIncomePerDay - $avgSpentPerDay;

        $forecast = [];
        $running = 0;

        for ($i = 1; $i <= 30; $i++) {
            $running += $dailyNet;
            $forecast[] = [
                'day' => $i,
                'projected_net' => round($running, 2)
            ];
        }

        return $forecast;
    }

    /**
     * Summary of categoryTotals
     * @param mixed $transactions
     */
    private function categoryTotals($transactions)
    {
        return $transactions
            ->groupBy(fn($tx) => $tx['personal_finance_category']['primary'] ?? 'UNCATEGORIZED')
            ->map(fn($group) => $group->sum('amount'));
    }

    /**
     * Summary of merchantTotals
     * @param mixed $transactions
     */
    private function merchantTotals($transactions)
    {
        return $transactions
            ->groupBy(fn($tx) => $tx['merchant_name'] ?? $tx['name'])
            ->map(fn($group) => $group->sum('amount'));
    }

    /**
     * Summary of calculateDrift
     * @param mixed $oldTotals
     * @param mixed $newTotals
     * @return array{change: float, direction: string, new: float, old: float, "percent_change": float[]}
     */
    private function calculateDrift($oldTotals, $newTotals)
    {
        $categories = $oldTotals->keys()->merge($newTotals->keys())->unique();

        $drift = [];

        foreach ($categories as $cat) {
            $old = $oldTotals[$cat] ?? 0;
            $new = $newTotals[$cat] ?? 0;

            $change = $new - $old;

            $percent = ($old != 0)
                ? ($change / abs($old)) * 100
                : ($new != 0 ? 100 : 0);

            $drift[$cat] = [
                'old' => round($old, 2),
                'new' => round($new, 2),
                'change' => round($change, 2),
                'percent_change' => round($percent, 2),
                'direction' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'flat'),
            ];
        }

        return $drift;
    }

    /**
     * Summary of getUserAccessTokenTableData
     * @param mixed $Request
     * @return \Illuminate\Support\Collection<int, \stdClass>
     */
    private function getUserAccessTokenTableData($Request)
    {
        $institution_id = $Request->input('institutionId') ?? '';
        Log::channel('plaid')->error(
                'PremiumFeaturesController:getUserAccessTokenTableData:callQuery',
                [
                    'post' => $Request->all(),
                ]
            );
        $data = DB::table('user_access_tokens')
            ->where('user_id', '=', $Request->user()->id)
            ->where('institution_id', '=', $institution_id)
            ->get();
        return $data;
    }

    /**
     * Summary of encryptData
     * @param mixed $data
     * @param mixed $iv
     * @return bool|string
     */
    private function encryptData($data, $iv)
    {
        $encryptedData = openssl_encrypt(
            $data,
            config('app.cipher'),
            config('app.encryption_key'),
            0,
            $iv
        );
        return $encryptedData;
    }

    /**
     * Summary of decryptData
     * @param mixed $data
     * @param mixed $iv
     * @return bool|string
     */
    private function decryptData($data, $iv)
    {
        return openssl_decrypt(
            base64_decode($data),
            config('app.cipher'),
            config('app.encryption_key'),
            0,
            base64_decode($iv)
        );
    }

    /**
     * Summary of getIV
     * @return string
     */
    private function getIV()
    {
        $ciphering = config('app.cipher');
        $iv_length = openssl_cipher_iv_length($ciphering);
        return random_bytes($iv_length);
    }

    public function checkItemStatus(Request $Request)
    {
        $data = DB::table('user_access_tokens')
            ->where('user_id', '=', $Request->user()->id)
            ->where('institution_id', '=', $Request->input('institution_id'))
            ->get();
        $decrypt_access_token = $this->decryptData($data[0]->access_token, $data[0]->iv);
        $data = $this->GenericGetData('accounts/get', $decrypt_access_token);
        if($data['statusCode'] === 200){
            return response()->json([
                'status' => 200,
            ]);
        }
        if($data['statusCode'] === 400){
            $error = $data['content'];
            $account_selection_enabled = false;
            $updateModeHooks = [
                'ITEM_LOGIN_REQUIRED',
                'PENDING_EXPIRATION',
                'PENDING_DISCONNECT',
                'NEW_ACCOUNTS_AVAILABLE',
            ];
            if(in_array($error['error_code'], $updateModeHooks)){
                if($error['error_code'] === 'NEW_ACCOUNTS_AVAILABLE'){
                    $account_selection_enabled = true;
                }
                $user = [
                    'client_user_id' => (string) $Request->user()->id,
                ];
                $endpoint = "https://production.plaid.com/link/token/create";
                $response = Http::acceptJson()->post($endpoint, [
                    'client_id' => config('app.plaid_client_id'),
                    'secret' => config('app.plaid_secret_prod'),
                    'client_name' => 'Countin Cookies',
                    'user' => $user,
                    'products' => ["transactions", "liabilities", "investments"],
                    'country_codes' => ["US"],
                    'language' => 'en',
                    'access_token' => $decrypt_access_token,
                    'update' => ["account_selection_enabled" => $account_selection_enabled],
                    "redirect_uri" => "https://example.com/callback",
                ]);
                return response()->json([
                    'status' => 400,
                    'requires_update' => true,
                    "updateAccessToken" => json_decode($response->body(), true),
                ]);
            }
            return response()->json([
                'status' => 400,
                'requires_update' => false,
                'error_code' => $error['error_code'],
                'error_message' => $error['error_message'],
            ]);
        } 
    }
}
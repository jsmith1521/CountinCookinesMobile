<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CanUserMakeMoreThanOneBudget
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info(
            'CanUserMakeMoreThanOneBudget:handle:callQuery',
            [
                'post' => $request->all(),
            ]
        );
        $count = DB::table('incoming_data_table')
            ->where('user_id', $request->user()->id)
            ->count();
        if ($count >= 1 && !$request->user()->is_premium_user) {
            return redirect('/dashboard')
            ->with('error', 'You can only create one budget. Please delete your existing budget to create a new one. 
            If you want to create multiple budgets, please consider subscribing to our premium plan.');
        }
        return $next($request);
    }
}

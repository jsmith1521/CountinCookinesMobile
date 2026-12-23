<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BudgetTestSeeder extends Seeder
{
    public function run()
    {
        $userId = 1; // change if needed
        $budgetName = 'Household';

        // Start from current month, go back 18 months
        $months = [];
        $current = Carbon::now()->startOfMonth();

        for ($i = 0; $i < 18; $i++) {
            $months[] = $current->copy()->subMonths($i)->format('m/Y');
        }

        foreach ($months as $month) {

            // Parse month/year into a Carbon date for due/paid dates
            [$m, $y] = explode('/', $month);
            $baseDate = Carbon::createFromDate($y, $m, 1);

            // ---------- INCOMING ----------
            DB::table('incoming_data_table')->insert([
                'user_id' => $userId,
                'name' => $budgetName,
                'nameofIncome' => 'Paycheck',
                'typeofIncome' => 'Salary',
                'frequencyofIncome' => 'Bi-Weekly',
                'amountofIncome' => rand(1800, 2600),
                'budgetMonthYear' => $month,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ---------- OUTGOING: Rent ----------
            DB::table('outgoing_data_table')->insert([
                'user_id' => $userId,
                'name' => $budgetName,
                'nameofOutgoing' => 'Rent',
                'typeofOutgoing' => 'Housing',
                'frequencyofOutgoing' => 'Monthly',
                'amountofOutgoing' => rand(1200, 1800),
                'dueDate' => $baseDate->copy()->day(1)->toDateString(),
                'datePaid' => $baseDate->copy()->day(rand(1, 5))->toDateString(),
                'budgetMonthYear' => $month,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ---------- OUTGOING: Utilities ----------
            DB::table('outgoing_data_table')->insert([
                'user_id' => $userId,
                'name' => $budgetName,
                'nameofOutgoing' => 'Utilities',
                'typeofOutgoing' => 'Electric',
                'frequencyofOutgoing' => 'Monthly',
                'amountofOutgoing' => rand(120, 250),
                'dueDate' => $baseDate->copy()->day(10)->toDateString(),
                'datePaid' => $baseDate->copy()->day(rand(8, 15))->toDateString(),
                'budgetMonthYear' => $month,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ---------- OUTGOING: Internet ----------
            DB::table('outgoing_data_table')->insert([
                'user_id' => $userId,
                'name' => $budgetName,
                'nameofOutgoing' => 'Internet',
                'typeofOutgoing' => 'Service',
                'frequencyofOutgoing' => 'Monthly',
                'amountofOutgoing' => rand(60, 120),
                'dueDate' => $baseDate->copy()->day(15)->toDateString(),
                'datePaid' => $baseDate->copy()->day(rand(13, 20))->toDateString(),
                'budgetMonthYear' => $month,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

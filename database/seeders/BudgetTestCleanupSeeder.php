<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BudgetTestCleanupSeeder extends Seeder
{
    public function run()
    {
        DB::table('incoming_data_table')
            ->where('name', 'Household')
            ->delete();

        DB::table('outgoing_data_table')
            ->where('name', 'Household')
            ->delete();
    }
}

<?php

namespace Database\Seeders;

use App\Models\pfc_taxonomy;
use Illuminate\Database\Seeder;

class PfcTaxonomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/pfc-taxonomy-all.csv');
        $file = fopen($path, 'r');
        fgetcsv($file);
        $rowIndex = 0;
        while (($row = fgetcsv($file)) !== false) {
            // Skip second row (the note row)
            if ($rowIndex === 0 && str_starts_with($row[0], 'Note:')) {
                $rowIndex++;
                continue;
            }
            pfc_taxonomy::create([
                'pfcv2_primary'        => $row[0] ?? null,
                'pfcv2_detailed'       => $row[1] ?? null,
                'pfcv2_description'    => $row[2] ?? null,
                'pfcv1_primary'        => $row[3] ?? null,
                'pfcv1_detailed'       => $row[4] ?? null,
                'pfcv1_description'    => $row[5] ?? null,
            ]);
            $rowIndex++;
        }
        fclose($file);
    }
}

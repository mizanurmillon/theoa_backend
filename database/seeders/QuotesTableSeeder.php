<?php
namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuotesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = storage_path('app/quotes.csv');

        if (! file_exists($filePath)) {
            $this->command->error('CSV file not found: ' . $filePath);
            return;
        }
        $startDate = Carbon::create(2012, 1, 1);
        $csvData   = array_map('str_getcsv', file($filePath));
        array_shift($csvData); // Remove header row

        $quotes = [];
        foreach ($csvData as $index => $row) {
            $date     = $startDate->copy()->addDays($index)->format('m-d');
            // $date     = $startDate->copy()->addDays($index);
            $quotes[] = [
                'day'         => $date,
                'quote'       => $row[1] ?? 'No quote available',
                'source'      => $row[2] ?? 'Unknown',
                'explanation' => $row[3] ?? null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        $totalQuotes = count($quotes);
        while ($totalQuotes < 365) {
            $quotes[] = [
                'day'         => $date,
                'quote'       => 'No quote available',
                'source'      => 'Unknown',
                'explanation' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
            $totalQuotes++;
        }

        DB::table('quotes')->insert($quotes);
    }

}

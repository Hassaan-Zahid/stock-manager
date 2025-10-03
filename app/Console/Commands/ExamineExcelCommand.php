<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ExamineExcelCommand extends Command
{
    protected $signature = 'examine:excel';
    protected $description = 'Examine the structure of the Excel file';

    public function handle()
    {
        try {
            $filePath = public_path('Dummy Data & Guidance.xlsx');
            
            if (!file_exists($filePath)) {
                $this->error("File not found: {$filePath}");
                return;
            }
            
            $this->info("Examining Excel file: {$filePath}");
            
            // Read the Excel file without using the import class
            $data = Excel::toArray([], $filePath);
            
            if (!empty($data[0])) {
                $this->info("First sheet data:");
                $this->info("Number of rows: " . count($data[0]));
                $this->newLine();
                
                // Show first 10 rows
                for ($i = 0; $i < min(10, count($data[0])); $i++) {
                    $this->info("Row " . ($i + 1) . ":");
                    $this->line(json_encode($data[0][$i], JSON_PRETTY_PRINT));
                    $this->newLine();
                }
            } else {
                $this->error("No data found in the Excel file.");
            }
            
        } catch (\Exception $e) {
            $this->error("Error reading Excel file: " . $e->getMessage());
        }
    }
}

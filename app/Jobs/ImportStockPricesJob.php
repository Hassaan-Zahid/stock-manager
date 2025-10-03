<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\StockPrice;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class ImportStockPricesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $company;

    /**
     * Create a new job instance.
     */
    public function __construct($filePath, $company = 'Dummy Company')
    {
        $this->filePath = $filePath;
        $this->company = $company;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Clear existing data for this company
            StockPrice::where('company', $this->company)->delete();
            
            // Load Excel file directly
            $spreadsheet = IOFactory::load($this->filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();
            
            $importedCount = 0;
            $skippedCount = 0;
            
            // Process rows 10 to end (skip header at row 9)
            for ($row = 10; $row <= $highestRow; $row++) {
                $cellA = $worksheet->getCell('A' . $row)->getCalculatedValue();
                $cellB = $worksheet->getCell('B' . $row)->getCalculatedValue();
                
                // Skip empty rows
                if (empty($cellA) || empty($cellB)) {
                    $skippedCount++;
                    continue;
                }
                
                try {
                    // Convert Excel serial date to Carbon date
                    $carbonDate = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cellA));
                    
                    // Create and save the record
                    StockPrice::create([
                        'company' => $this->company,
                        'date'    => $carbonDate->format('Y-m-d'),
                        'price'   => $cellB,
                    ]);
                    
                    $importedCount++;
                    
                } catch (\Exception $e) {
                    $skippedCount++;
                }
            }
            
            \Log::info("Stock prices import completed. Imported: {$importedCount}, Skipped: {$skippedCount}");
            
        } catch (\Exception $e) {
            \Log::error("Stock prices import failed: " . $e->getMessage());
            throw $e;
        }
    }
}

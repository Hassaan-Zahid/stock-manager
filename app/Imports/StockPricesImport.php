<?php

namespace App\Imports;

use App\Models\StockPrice;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class StockPricesImport implements ToModel, WithStartRow
{
    public function model(array $row)
    {
        // Skip empty rows - data is in numeric indices 0 and 1
        if (empty($row[0]) || empty($row[1])) {
            return null;
        }

        // Convert Excel serial date to Carbon date
        $excelDate = $row[0]; // First column is date
        $carbonDate = Carbon::instance(Date::excelToDateTimeObject($excelDate));

        return new StockPrice([
            'company' => 'Dummy Company',
            'date'    => $carbonDate->format('Y-m-d'),
            'price'   => $row[1], // Second column is price
        ]);
    }

    /**
     * Tell Excel which row is the header row ("Date | stock_price")
     * Row 9 contains the headers
     */
    public function startRow(): int
    {
        return 10; // Start from row 10 (after header at row 9)
    }

}

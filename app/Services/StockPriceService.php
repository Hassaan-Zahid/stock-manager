<?php

namespace App\Services;

use App\Models\StockPrice;
use App\Repositories\StockPriceRepository;
use App\Exceptions\StockDataNotFoundException;
use Carbon\Carbon;

class StockPriceService
{
    public function __construct(
        private StockPriceRepository $stockPriceRepository
    ) {}

    /**
     * Compare stock prices between two dates
     */
    public function compareDates(string $company, string $fromDate, string $toDate): array
    {
        $fromData = $this->stockPriceRepository->findClosestDateBefore($company, $fromDate);
        $toData = $this->stockPriceRepository->findClosestDateAfter($company, $toDate);

        if (!$fromData || !$toData) {
            throw new StockDataNotFoundException('Data not available for the specified date range');
        }

        return $this->calculatePriceChange($fromData, $toData);
    }

    /**
     * Calculate price change for a specific period
     */
    public function periodChange(string $company, string $period): array
    {
        $toData = $this->stockPriceRepository->findLatestPrice($company);

        if (!$toData) {
            throw new StockDataNotFoundException('No data available for the company');
        }

        $fromData = $this->getFromDataForPeriod($company, $period, $toData);

        if (!$fromData) {
            throw new StockDataNotFoundException('Data not available for the specified period');
        }

        return $this->calculatePriceChange($fromData, $toData);
    }

    /**
     * Get import status information
     */
    public function getImportStatus(): array
    {
        $count = $this->stockPriceRepository->getTotalRecords();
        $latestRecord = $this->stockPriceRepository->getLatestRecord();

        return [
            'total_records' => $count,
            'latest_import' => $latestRecord?->created_at,
            'status' => $count > 0 ? 'completed' : 'pending'
        ];
    }

    /**
     * Get from data based on period
     */
    private function getFromDataForPeriod(string $company, string $period, StockPrice $toData): ?StockPrice
    {
        return match ($period) {
            '1D' => $this->stockPriceRepository->findLatestPriceBefore($company, $toData->date),
            '1M' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subMonth()),
            '3M' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subMonths(3)),
            '6M' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subMonths(6)),
            'YTD' => $this->stockPriceRepository->findEarliestDateAfter($company, now()->startOfYear()),
            '1Y' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subYear()),
            '3Y' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subYears(3)),
            '5Y' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subYears(5)),
            '10Y' => $this->stockPriceRepository->findClosestDateBefore($company, now()->subYears(10)),
            'MAX' => $this->stockPriceRepository->findEarliestPrice($company),
            default => throw new \InvalidArgumentException("Invalid period: {$period}")
        };
    }

    /**
     * Calculate price change between two stock price records
     */
    private function calculatePriceChange(StockPrice $fromData, StockPrice $toData): array
    {
        $change = $toData->price - $fromData->price;
        $percentage = $fromData->price > 0 
            ? (($toData->price / $fromData->price) - 1) * 100 
            : 0;

        return [
            'from_date' => $fromData->date,
            'to_date' => $toData->date,
            'from_price' => $fromData->price,
            'to_price' => $toData->price,
            'change' => $change,
            'percentage_change' => round($percentage, 2),
        ];
    }
}

<?php

namespace App\Repositories;

use App\Models\StockPrice;
use Carbon\Carbon;

class StockPriceRepository
{
    /**
     * Find the closest date before or equal to the given date
     */
    public function findClosestDateBefore(string $company, string $date): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->where('date', '<=', $date)
            ->orderBy('date', 'desc')
            ->first();
    }

    /**
     * Find the closest date after or equal to the given date
     */
    public function findClosestDateAfter(string $company, string $date): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->where('date', '>=', $date)
            ->orderBy('date', 'asc')
            ->first();
    }

    /**
     * Find the latest price for a company
     */
    public function findLatestPrice(string $company): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->orderBy('date', 'desc')
            ->first();
    }

    /**
     * Find the latest price before a specific date
     */
    public function findLatestPriceBefore(string $company, string $date): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->where('date', '<', $date)
            ->orderBy('date', 'desc')
            ->first();
    }

    /**
     * Find the earliest date after a specific date
     */
    public function findEarliestDateAfter(string $company, Carbon $date): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->where('date', '>=', $date)
            ->orderBy('date', 'asc')
            ->first();
    }

    /**
     * Find the earliest price for a company
     */
    public function findEarliestPrice(string $company): ?StockPrice
    {
        return StockPrice::where('company', $company)
            ->orderBy('date', 'asc')
            ->first();
    }

    /**
     * Get total number of records
     */
    public function getTotalRecords(): int
    {
        return StockPrice::count();
    }

    /**
     * Get the latest record by creation date
     */
    public function getLatestRecord(): ?StockPrice
    {
        return StockPrice::latest('created_at')->first();
    }

    /**
     * Create a new stock price record
     */
    public function create(array $data): StockPrice
    {
        return StockPrice::create($data);
    }

    /**
     * Create multiple stock price records
     */
    public function createMany(array $data): bool
    {
        return StockPrice::insert($data);
    }
}

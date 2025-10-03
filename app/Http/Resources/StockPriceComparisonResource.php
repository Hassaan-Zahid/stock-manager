<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockPriceComparisonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'from_date' => $this->resource['from_date'],
            'to_date' => $this->resource['to_date'],
            'from_price' => $this->resource['from_price'],
            'to_price' => $this->resource['to_price'],
            'change' => $this->resource['change'],
            'percentage_change' => $this->resource['percentage_change'],
            'formatted_change' => $this->formatChange($this->resource['change']),
            'formatted_percentage' => $this->formatPercentage($this->resource['percentage_change']),
        ];
    }

    /**
     * Format the price change with proper sign
     */
    private function formatChange(float $change): string
    {
        $sign = $change >= 0 ? '+' : '';
        return $sign . number_format($change, 2);
    }

    /**
     * Format the percentage change with proper sign
     */
    private function formatPercentage(float $percentage): string
    {
        $sign = $percentage >= 0 ? '+' : '';
        return $sign . number_format($percentage, 2) . '%';
    }
}

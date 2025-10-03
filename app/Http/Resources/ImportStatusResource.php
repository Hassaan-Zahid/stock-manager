<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ImportStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'total_records' => $this->resource['total_records'],
            'latest_import' => $this->resource['latest_import'],
            'status' => $this->resource['status'],
            'formatted_latest_import' => $this->formatDate($this->resource['latest_import']),
            'is_data_available' => $this->resource['total_records'] > 0,
        ];
    }

    /**
     * Format the latest import date
     */
    private function formatDate($date): ?string
    {
        if (!$date) {
            return null;
        }

        return $date instanceof \Carbon\Carbon 
            ? $date->format('Y-m-d H:i:s')
            : $date;
    }
}

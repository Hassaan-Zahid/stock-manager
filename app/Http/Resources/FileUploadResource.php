<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileUploadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'message' => $this->resource['message'],
            'file_name' => $this->resource['file_name'] ?? null,
            'file_path' => $this->resource['file_path'] ?? null,
            'upload_timestamp' => now()->toISOString(),
            'status' => 'processing',
        ];
    }
}

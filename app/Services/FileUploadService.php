<?php

namespace App\Services;

use App\Jobs\ImportStockPricesJob;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Handle file upload and dispatch import job
     */
    public function uploadAndProcess(UploadedFile $file): array
    {
        $fileName = $this->generateFileName($file);
        $filePath = $this->storeFile($file, $fileName);
        
        $this->dispatchImportJob($filePath);

        return [
            'message' => 'File uploaded, processing in background.',
            'file_name' => $fileName,
            'file_path' => $filePath
        ];
    }

    /**
     * Generate unique filename
     */
    private function generateFileName(UploadedFile $file): string
    {
        return time() . '_' . $file->getClientOriginalName();
    }

    /**
     * Store file in storage
     */
    private function storeFile(UploadedFile $file, string $fileName): string
    {
        return $file->storeAs('uploads', $fileName, 'public');
    }

    /**
     * Dispatch import job to queue
     */
    private function dispatchImportJob(string $filePath): void
    {
        ImportStockPricesJob::dispatch(storage_path('app/public/' . $filePath));
    }

    /**
     * Validate file type
     */
    public function validateFile(UploadedFile $file): bool
    {
        $allowedMimes = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
        
        return in_array($file->getMimeType(), $allowedMimes) && 
               in_array($file->getClientOriginalExtension(), ['xlsx', 'csv']);
    }

    /**
     * Get file size in MB
     */
    public function getFileSizeInMB(UploadedFile $file): float
    {
        return round($file->getSize() / 1024 / 1024, 2);
    }
}

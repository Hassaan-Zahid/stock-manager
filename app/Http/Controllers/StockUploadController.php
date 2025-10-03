<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockUploadRequest;
use App\Http\Resources\FileUploadResource;
use App\Http\Resources\ImportStatusResource;
use App\Services\FileUploadService;
use App\Services\StockPriceService;
use Illuminate\Http\JsonResponse;

class StockUploadController extends Controller
{
    public function __construct(
        private FileUploadService $fileUploadService,
        private StockPriceService $stockPriceService
    ) {}

    /**
     * Upload and process stock price file
     */
    public function upload(StockUploadRequest $request): JsonResponse
    {
        try {
            $result = $this->fileUploadService->uploadAndProcess($request->file('file'));
            
            return response()->json(new FileUploadResource($result));
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while uploading the file'], 500);
        }
    }

    /**
     * Get import status information
     */
    public function getImportStatus(): JsonResponse
    {
        try {
            $status = $this->stockPriceService->getImportStatus();
            
            return response()->json(new ImportStatusResource($status));
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while retrieving import status'], 500);
        }
    }
}

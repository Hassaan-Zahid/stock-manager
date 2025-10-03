<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompareDatesRequest;
use App\Http\Requests\PeriodChangeRequest;
use App\Http\Resources\StockPriceComparisonResource;
use App\Services\StockPriceService;
use App\Exceptions\StockDataNotFoundException;
use Illuminate\Http\JsonResponse;

class StockApiController extends Controller
{
    public function __construct(
        private StockPriceService $stockPriceService
    ) {}

    /**
     * Compare stock prices between two dates
     */
    public function compareDates(CompareDatesRequest $request): JsonResponse
    {
        try {
            $result = $this->stockPriceService->compareDates(
                $request->validated()['company'],
                $request->validated()['from_date'],
                $request->validated()['to_date']
            );

            return response()->json(new StockPriceComparisonResource($result));
        } catch (StockDataNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while processing the request'], 500);
        }
    }

    /**
     * Get stock price change for a specific period
     */
    public function periodChange(PeriodChangeRequest $request): JsonResponse
    {
        try {
            $result = $this->stockPriceService->periodChange(
                $request->validated()['company'],
                $request->validated()['period']
            );

            return response()->json(new StockPriceComparisonResource($result));
        } catch (StockDataNotFoundException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while processing the request'], 500);
        }
    }
}


<?php

namespace App\Exceptions;

use Exception;

class StockDataNotFoundException extends Exception
{
    /**
     * Create a new exception instance.
     */
    public function __construct(string $message = 'Stock data not found')
    {
        parent::__construct($message);
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render($request)
    {
        return response()->json([
            'error' => 'Data not found',
            'message' => $this->getMessage(),
        ], 404);
    }
}

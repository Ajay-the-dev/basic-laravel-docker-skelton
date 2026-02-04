<?php

namespace App\Exceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class TaxServiceException extends Exception
{
    
    protected $code = 400;
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'type'    => 'TaxServiceError',
            'message' => $this->getMessage(),
        ], $this->getCode() ?: 400);
    }
}

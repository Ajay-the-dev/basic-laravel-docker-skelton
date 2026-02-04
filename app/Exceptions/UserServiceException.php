<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class UserServiceException extends Exception
{
    protected $code = 400;
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'type'    => 'UserServiceError',
            'message' => $this->getMessage(),
        ], $this->getCode() ?: 400);
    }
}

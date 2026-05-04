<?php

namespace App\Exceptions;

use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class CustomException extends Exception
{
    use ResponseTrait;

    public function __construct(
        public $message = '',
        public $statusCode = '400',
        public $extra = []
    ) {
        parent::__construct($message);
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request): JsonResponse
    {
        return $this->failed(
            $this->statusCode,
            $this->message,
            $this->extra,
        );
    }
}

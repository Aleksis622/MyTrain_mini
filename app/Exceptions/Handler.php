<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use RuntimeException;
use Throwable;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types that are not reported.
     *
     * @var array<int,
     */
    protected $dontReport = [

    ];

    /**
     * A list of inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks.
     */
    public function register(): void
    {
        
        $this->renderable(function (Throwable $e, $request) {
            
           
            if (config('app.debug')) {
                return parent::render($request, $e);
            }

            
            if ($e instanceof QueryException) {
                Log::error("Database QueryException: " . $e->getMessage());
                return response()->view('errors.custom', [
                    'message' => 'Database error occurred. Please try again later.'
                ], 500);
            }

            
            if ($e instanceof ModelNotFoundException) {
                return response()->view('errors.custom', [
                    'message' => 'Requested data not found.'
                ], 404);
            }

            
            if ($e instanceof RuntimeException) {
                Log::error("RuntimeException: " . $e->getMessage());
                return response()->view('errors.custom', [
                    'message' => $e->getMessage()
                ], 500);
            }

            
            Log::error("Unhandled Exception: " . $e->getMessage());

            return response()->view('errors.custom', [
                'message' => 'An unexpected error occurred. Please try again later.'
            ], 500);
        });
    }
}
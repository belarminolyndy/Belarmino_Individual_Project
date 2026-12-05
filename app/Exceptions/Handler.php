<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponses;

    public function render($request, Throwable $exception)
    {
        if (!$request->is('api/*')) {
            return parent::render($request, $exception);
        }

        $status = 500;
        $errors = [];

        if ($exception instanceof ValidationException) {
            $status = 422;

            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $errors[] = [
                        'status' => 422,
                        'message' => $message,
                        'source' => $field,
                    ];
                }
            }
        } elseif ($exception instanceof ModelNotFoundException) {
            $status = 404;

            $errors[] = [
                'status' => 404,
                'message' => 'Resource not found.',
                'source' => $exception->getModel() ?? '',
            ];
        } elseif ($exception instanceof NotFoundHttpException) {
            $status = 404;

            $errors[] = [
                'status' => 404,
                'message' => 'Route not found.',
                'source' => 'Route',
            ];
        } elseif ($exception instanceof AuthenticationException) {
            $status = 401;

            $errors[] = [
                'status' => 401,
                'message' => 'Unauthenticated.',
                'source' => '',
            ];
        } else {
            if ($exception instanceof HttpExceptionInterface) {
                $status = $exception->getStatusCode();
            }

            $errors[] = [
                'status' => $status,
                'message' => $status >= 500
                    ? 'Server error.'
                    : $exception->getMessage(),
                'source' => '',
            ];
        }

        if (config('app.debug')) {
            foreach ($errors as &$error) {
                $error['source'] = [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ];
            }
            unset($error);
        }

        return $this->error($errors, $status);
    }
}
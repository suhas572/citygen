<?php

namespace App\Support\Api;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ApiResponse
{
    public static function success(
        mixed $data = null,
        ?string $message = null,
        int $status = Response::HTTP_OK,
        array $meta = [],
    ): JsonResponse {
        $payload = ['data' => $data];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    public static function error(
        string $message,
        string $code,
        int $status = Response::HTTP_BAD_REQUEST,
        array $errors = [],
    ): JsonResponse {
        return response()->json([
            'message' => $message,
            'code' => $code,
            'errors' => $errors,
            'request_id' => request()->attributes->get('request_id'),
        ], $status);
    }

    public static function fromException(Throwable $exception, Request $request): JsonResponse
    {
        if ($exception instanceof AuthenticationException) {
            return self::error(
                message: 'Unauthenticated.',
                code: 'unauthenticated',
                status: Response::HTTP_UNAUTHORIZED,
            );
        }

        if ($exception instanceof ValidationException) {
            return self::error(
                message: 'Validation failed.',
                code: 'validation_error',
                status: Response::HTTP_UNPROCESSABLE_ENTITY,
                errors: $exception->errors(),
            );
        }

        if ($exception instanceof HttpExceptionInterface) {
            return self::error(
                message: $exception->getMessage() ?: 'Request failed.',
                code: 'http_'.$exception->getStatusCode(),
                status: $exception->getStatusCode(),
            );
        }

        $message = config('app.debug')
            ? $exception->getMessage()
            : 'Something went wrong.';

        return self::error(
            message: $message,
            code: 'server_error',
            status: Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
}

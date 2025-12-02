<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ItemNotFoundException;
use Illuminate\Validation\ValidationException;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e): \Symfony\Component\HttpFoundation\Response
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'status' => 'error',
                'title' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (
            $e instanceof ModelNotFoundException ||
            $e instanceof NotFoundExceptionInterface ||
            $e instanceof ItemNotFoundException ||
            $e instanceof NotFoundHttpException
        ) {
            return response()->json([
                'status' => 'error',
                'title' => "Не найдено",
            ], Response::HTTP_NOT_FOUND);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'status' => 'error',
                'title' => 'Не авторизован'
            ], Response::HTTP_UNAUTHORIZED);
        }

        Log::error($e);
        return response()->json([
                'status' => 'error',
                'title' => "Внутренняя ошибка сервера"
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

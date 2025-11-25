<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
    api: __DIR__ . '/../routes/api.php',
  )
  ->withMiddleware(function (Middleware $middleware): void {
    // Force all requests to accept JSON
    $middleware->api(prepend: [
      \App\Http\Middleware\ForceJsonResponse::class,
      \Illuminate\Http\Middleware\HandleCors::class,
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions): void {
    // Force all exceptions to return JSON responses
    $exceptions->shouldRenderJsonWhen(function () {
      return true;
    });

    // Handle authentication failures with proper 403 response
    $exceptions->render(function (AuthenticationException $e, $request) {
      logger("We are here in the exception");
      return response()->json([
        'message' => 'Unauthenticated.'
      ], 403);
    });
  })->create();

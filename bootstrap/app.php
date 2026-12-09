<?php

use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\OrderNotFoundException;
use App\Exceptions\ProductNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => true);

        $exceptions->render(fn (ProductNotFoundException $e) => response()->json([
            'message' => $e->getMessage(),
            'error' => 'product_not_found',
            'data' => ['product_id' => $e->productId],
        ], 404));

        $exceptions->render(fn (OrderNotFoundException $e) => response()->json([
            'message' => $e->getMessage(),
            'error' => 'order_not_found',
            'data' => ['order_id' => $e->orderId],
        ], 404));

        $exceptions->render(fn (EmptyCartException $e) => response()->json([
            'message' => $e->getMessage(),
            'error' => 'empty_cart',
            'data' => ['customer_name' => $e->customerName],
        ], 422));

        $exceptions->render(fn (InvalidStatusTransitionException $e) => response()->json([
            'message' => $e->getMessage(),
            'error' => 'invalid_status_transition',
            'data' => ['from' => $e->from->value, 'to' => $e->to->value],
        ], 422));
    })->create();
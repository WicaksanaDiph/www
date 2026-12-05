<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () { // ini buat jalanin function setelah semua rute ke register, urutannya diatur sama Laravel (bukan dari posisi di kode), jadi dia pasti jalan paling akhir
                    Route::any('api/{any}', function () { // ini buat nangkep request yang masuk dengan prefix /api, sampai berapa segmen pun (api/produk, api/produk/5, dst) karena ada .* di where
                        return response()->json([
                            'message' => 'This route no longer exists. The API has moved to /api/v1.',
                        ], 410);
                    })->where('any', '^(?!v1(/|$)).*'); // disini baru di handle segala request yang masuk dengan prefix api, sedangkan (?!v1(/|$)) artinya jangan tangkap request yang segmen pertama setelah api/ nya adalah v1
                },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CekRole::class,
            'nocache' => \App\Http\Middleware\NoCache::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 419 (token CSRF/sesi kedaluwarsa): jangan tampilkan halaman error,
        // arahkan pengguna dengan pesan yang jelas.
        // Catatan: Laravel mengubah TokenMismatchException menjadi HttpException 419
        // sebelum callback ini dipanggil, jadi yang dicek adalah kode statusnya.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }
            // Logout dengan sesi yang sudah habis = sudah logout, cukup ke halaman login.
            if ($request->is('logout')) {
                return redirect()->route('login');
            }
            return redirect()->back(fallback: route('login'))
                ->withInput($request->except(['password', 'password_confirmation', '_token']))
                ->with('peringatan', 'Sesi halaman sudah kedaluwarsa. Silakan coba lagi.');
        });
    })->create();

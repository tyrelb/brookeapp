<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsNotSuspended;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Livewire\Features\SupportFileUploads\MissingFileUploadsTraitException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'not-suspended' => EnsureUserIsNotSuspended::class,
        ]);

        // Written by a script in partials/head, so it arrives unencrypted.
        $middleware->encryptCookies(except: ['narrow_screen']);

        $middleware->web(append: [SecurityHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // No component takes file uploads, so a call to Livewire's _startUpload is a
        // scanner probing for one. Livewire refuses it before any file is touched;
        // answer 400 rather than a 500 that gets reported as an app error.
        $exceptions->map(
            MissingFileUploadsTraitException::class,
            fn () => new BadRequestHttpException,
        );
        $exceptions->dontReport(MissingFileUploadsTraitException::class);
    })->create();

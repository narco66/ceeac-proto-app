<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // ── 401 / Unauthenticated ─────────────────────────────────────────
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Non authentifié.'], 401);
            }
            return redirect()->guest(route('login'))
                ->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        });

        // ── 403 / Unauthorized ────────────────────────────────────────────
        $exceptions->render(function (AuthorizationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Action non autorisée.'], 403);
            }
            // Si on peut revenir en arrière proprement, on redirige avec un message
            if ($request->method() === 'GET' && url()->previous() !== url()->current()) {
                return redirect()->back()
                    ->with('error', 'Vous n\'avez pas les permissions nécessaires pour effectuer cette action.');
            }
            return response()->view('errors.403', ['exception' => $e], 403);
        });

        // ── 404 / Model not found ─────────────────────────────────────────
        $exceptions->render(function (ModelNotFoundException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ressource introuvable.'], 404);
            }
            return response()->view('errors.404', ['exception' => $e], 404);
        });

        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Route introuvable.'], 404);
            }
            return response()->view('errors.404', ['exception' => $e], 404);
        });

        // ── 405 / Method Not Allowed ──────────────────────────────────────
        $exceptions->render(function (MethodNotAllowedHttpException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Méthode HTTP non autorisée.'], 405);
            }
            return redirect()->back()
                ->with('error', 'La méthode utilisée n\'est pas autorisée pour cette URL.');
        });

        // ── 419 / CSRF Token Mismatch ─────────────────────────────────────
        $exceptions->render(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expirée. Veuillez rafraîchir la page.'], 419);
            }
            return response()->view('errors.419', ['exception' => $e], 419);
        });

        // ── 500 / Erreurs génériques HTTP ─────────────────────────────────
        $exceptions->render(function (HttpException $e, $request) {
            $status = $e->getStatusCode();
            $view   = "errors.{$status}";
            if ($status >= 500 && view()->exists($view)) {
                return response()->view($view, ['exception' => $e], $status);
            }
        });

    })->create();

<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Les pages d'erreur (404…) sont rendues hors middleware de route :
        // on y applique aussi les contenus modifiés depuis l'administration.
        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            try {
                \App\Support\Overrides::apply(app()->getLocale());
            } catch (\Throwable) {
                // base indisponible : on garde les textes d'origine
            }

            return null;
        });
    }
}

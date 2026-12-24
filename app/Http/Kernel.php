<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class, // Gestion des proxys de confiance
        \Fruitcake\Cors\HandleCors::class, // Support des requêtes CORS
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class, // Blocage pendant la maintenance
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class, // Validation de la taille des requêtes POST
        \App\Http\Middleware\TrimStrings::class, // Suppression des espaces inutiles
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class, // Conversion des chaînes vides en NULL
    ];

    /**
     * The application's route middleware groups.
     *
     * These middleware are applied to groups of routes.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class, // Chiffrement des cookies
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, // Ajout des cookies à la réponse
            \Illuminate\Session\Middleware\StartSession::class, // Démarrage de la session
            \Illuminate\View\Middleware\ShareErrorsFromSession::class, // Partage des erreurs de session
            \App\Http\Middleware\VerifyCsrfToken::class, // Protection CSRF
            \Illuminate\Routing\Middleware\SubstituteBindings::class, // Gestion des liaisons de modèle
        ],

        'api' => [
            'throttle:api', // Limite le nombre de requêtes API
            \Illuminate\Routing\Middleware\SubstituteBindings::class, // Gestion des liaisons de modèle
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to specific routes or groups of routes.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        // Middleware natifs...
        'auth' => \App\Http\Middleware\Authenticate::class,
        'is_admin' => \App\Http\Middleware\IsAdmin::class, // Middleware personnalisé
    ];
    

        
}

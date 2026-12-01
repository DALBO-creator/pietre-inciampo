<?php

use Controller\AdminPersonaController;
use Controller\PersonaController;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Util\Auth;

return function (App $app) {
    $app->get('/persone', [PersonaController::class, 'elenco']);
    $app->get('/persone/{id:[0-9]+}', [PersonaController::class, 'dettaglio']);

    // Solo chi ha fatto il login. Finché Auth (persona C) non esiste, l'area resta chiusa.
    $soloLoggati = function (Request $request, Handler $handler) use ($app) {
        if (!class_exists(Auth::class) || !Auth::loggato()) {
            return $app->getResponseFactory()->createResponse(302)
                ->withHeader('Location', APP_BASE_PATH . '/login');
        }
        return $handler->handle($request);
    };

    $app->group('/admin/persone', function (RouteCollectorProxy $g) {
        $g->get('', [AdminPersonaController::class, 'elenco']);
        $g->get('/nuova', [AdminPersonaController::class, 'nuovo']);
        $g->post('/nuova', [AdminPersonaController::class, 'crea']);
        $g->get('/{id:[0-9]+}/modifica', [AdminPersonaController::class, 'modifica']);
        $g->post('/{id:[0-9]+}/modifica', [AdminPersonaController::class, 'aggiorna']);
        $g->post('/{id:[0-9]+}/elimina', [AdminPersonaController::class, 'elimina']);
    })->add($soloLoggati);
};

<?php

use Controller\AdminGlossarioController;
use Controller\AuthController;
use Controller\GlossarioController;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Util\Auth;

return function (App $app) {
    $app->get('/glossario', [GlossarioController::class, 'index']);

    $app->get('/login', [AuthController::class, 'form']);
    $app->post('/login', [AuthController::class, 'accedi']);
    $app->post('/logout', [AuthController::class, 'esci']);

    $app->group('/admin', function (RouteCollectorProxy $admin) {
        $admin->get('', [AuthController::class, 'pannello']);

        $admin->get('/glossario', [AdminGlossarioController::class, 'elenco']);
        $admin->get('/glossario/nuovo', [AdminGlossarioController::class, 'nuovo']);
        $admin->post('/glossario/nuovo', [AdminGlossarioController::class, 'crea']);
        $admin->get('/glossario/{id:[0-9]+}/modifica', [AdminGlossarioController::class, 'modifica']);
        $admin->post('/glossario/{id:[0-9]+}/modifica', [AdminGlossarioController::class, 'aggiorna']);
        $admin->post('/glossario/{id:[0-9]+}/elimina', [AdminGlossarioController::class, 'elimina']);
    })->add(Auth::middleware());
};

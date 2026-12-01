<?php

use DI\Container;
use League\Plates\Engine;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../conf/config.php';

$view = new Engine(__DIR__ . '/../templates');
$view->registerFunction('url', fn(string $percorso = '') => APP_BASE_PATH . $percorso);

$container = new Container();
$container->set(Engine::class, $view);
AppFactory::setContainer($container);
$app = AppFactory::create();
$app->setBasePath(APP_BASE_PATH);

$app->addRoutingMiddleware();
$errori = $app->addErrorMiddleware(APP_ENV === 'development', true, true);

// Pagina 404 personalizzata
$errori->setErrorHandler(HttpNotFoundException::class, function ($request, $exception) use ($app, $view) {
    $response = $app->getResponseFactory()->createResponse(404);
    $response->getBody()->write($view->render('404'));
    return $response;
});

// Le route di ogni persona: i file esistono quando il suo branch viene unito
foreach (['public', 'persone', 'admin'] as $file) {
    $percorso = __DIR__ . "/../src/routes/$file.php";
    if (file_exists($percorso)) {
        (require $percorso)($app);
    }
}

$app->run();

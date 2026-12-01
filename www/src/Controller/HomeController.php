<?php

namespace Controller;

use League\Plates\Engine;
use Model\Persona;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController
{
    public function __construct(private Engine $view)
    {
    }

    public function index(Request $request, Response $response): Response
    {
        $response->getBody()->write($this->view->render('home', ['punti' => $this->punti()]));
        return $response;
    }

    private function punti(): array
    {
        // Finché il model di A non è disponibile, punti di prova
        if (!class_exists(Persona::class)) {
            return [
                ['lat' => 45.5416, 'lng' => 10.2118, 'titolo' => 'Brescia (prova)', 'url' => APP_BASE_PATH . '/persone'],
            ];
        }

        $punti = [];
        foreach ((new Persona())->conPietra() as $p) {
            $punti[] = [
                'lat' => (float) $p['lat'],
                'lng' => (float) $p['lng'],
                'titolo' => $p['nome'] . ' ' . $p['cognome'],
                'url' => APP_BASE_PATH . '/persone/' . $p['id'],
            ];
        }
        return $punti;
    }
}

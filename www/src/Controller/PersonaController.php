<?php

namespace Controller;

use League\Plates\Engine;
use Model\Persona;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpNotFoundException;

class PersonaController
{
    public function __construct(private Engine $view)
    {
    }

    public function elenco(Request $request, Response $response): Response
    {
        $q = trim((string) ($request->getQueryParams()['q'] ?? ''));
        $persone = (new Persona())->tutte($q);

        $response->getBody()->write($this->view->render('persone/elenco', [
            'persone' => $persone,
            'q' => $q,
        ]));
        return $response;
    }

    public function dettaglio(Request $request, Response $response, array $args): Response
    {
        $persona = (new Persona())->trova((int) $args['id']);
        if ($persona === null) {
            throw new HttpNotFoundException($request);
        }

        // Senza coordinate la mappa non viene mostrata
        $punti = [];
        if ($persona['lat'] !== null && $persona['lng'] !== null) {
            $punti[] = [
                'lat' => (float) $persona['lat'],
                'lng' => (float) $persona['lng'],
                'titolo' => $persona['nome'] . ' ' . $persona['cognome'],
                'url' => APP_BASE_PATH . '/persone/' . $persona['id'],
            ];
        }

        $response->getBody()->write($this->view->render('persone/dettaglio', [
            'persona' => $persona,
            'punti' => $punti,
        ]));
        return $response;
    }
}

<?php

namespace Controller;

use League\Plates\Engine;
use Model\Glossario;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class GlossarioController
{
    public function __construct(private Engine $view)
    {
    }

    public function index(Request $request, Response $response): Response
    {
        $response->getBody()->write($this->view->render('glossario/index', [
            'termini' => (new Glossario())->tutti(),
        ]));
        return $response;
    }
}

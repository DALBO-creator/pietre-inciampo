<?php

namespace Controller;

use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpBadRequestException;
use Util\Auth;
use Util\Csrf;

class AuthController
{
    public function __construct(private Engine $view)
    {
    }

    public function form(Request $request, Response $response): Response
    {
        if (Auth::loggato()) {
            return $this->vai($response, '/admin');
        }
        return $this->mostra($response, 'admin/login', ['errore' => null, 'username' => '']);
    }

    public function accedi(Request $request, Response $response): Response
    {
        if (!Csrf::valido()) {
            throw new HttpBadRequestException($request, 'Token CSRF non valido');
        }

        $dati = (array) $request->getParsedBody();
        $username = trim((string) ($dati['username'] ?? ''));
        if (Auth::login($username, (string) ($dati['password'] ?? ''))) {
            return $this->vai($response, '/admin');
        }

        return $this->mostra($response->withStatus(401), 'admin/login', [
            'errore' => 'Nome utente o password errati.',
            'username' => $username,
        ]);
    }

    public function esci(Request $request, Response $response): Response
    {
        if (!Csrf::valido()) {
            throw new HttpBadRequestException($request, 'Token CSRF non valido');
        }
        Auth::logout();
        return $this->vai($response, '/login');
    }

    public function pannello(Request $request, Response $response): Response
    {
        return $this->mostra($response, 'admin/pannello');
    }

    private function mostra(Response $response, string $template, array $dati = []): Response
    {
        $response->getBody()->write($this->view->render($template, $dati));
        return $response;
    }

    private function vai(Response $response, string $percorso): Response
    {
        return $response->withHeader('Location', APP_BASE_PATH . $percorso)->withStatus(302);
    }
}

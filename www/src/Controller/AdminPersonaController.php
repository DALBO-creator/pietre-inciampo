<?php

namespace Controller;

use League\Plates\Engine;
use Model\Persona;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpNotFoundException;
use Util\Csrf;

class AdminPersonaController
{
    public function __construct(private Engine $view)
    {
    }

    public function elenco(Request $request, Response $response): Response
    {
        $response->getBody()->write($this->view->render('admin/persone/elenco', [
            'persone' => (new Persona())->tutte(),
        ]));
        return $response;
    }

    public function nuovo(Request $request, Response $response): Response
    {
        return $this->form($response, null, [], []);
    }

    public function crea(Request $request, Response $response): Response
    {
        $input = (array) $request->getParsedBody();
        if (!Csrf::valido($input['csrf'] ?? null)) {
            return $this->form($response, null, $input, ['Sessione scaduta: riprova.'], 400);
        }

        [$dati, $errori] = (new Persona())->valida($input);
        if ($errori) {
            return $this->form($response, null, $input, $errori, 422);
        }

        (new Persona())->crea($dati);
        return $this->vaiAllElenco($response);
    }

    public function modifica(Request $request, Response $response, array $args): Response
    {
        $persona = $this->trovaOppure404($request, $args);
        return $this->form($response, (int) $persona['id'], $persona, []);
    }

    public function aggiorna(Request $request, Response $response, array $args): Response
    {
        $persona = $this->trovaOppure404($request, $args);
        $id = (int) $persona['id'];
        $input = (array) $request->getParsedBody();

        if (!Csrf::valido($input['csrf'] ?? null)) {
            return $this->form($response, $id, $input, ['Sessione scaduta: riprova.'], 400);
        }

        [$dati, $errori] = (new Persona())->valida($input);
        if ($errori) {
            return $this->form($response, $id, $input, $errori, 422);
        }

        (new Persona())->aggiorna($id, $dati);
        return $this->vaiAllElenco($response);
    }

    public function elimina(Request $request, Response $response, array $args): Response
    {
        $persona = $this->trovaOppure404($request, $args);
        $input = (array) $request->getParsedBody();

        if (Csrf::valido($input['csrf'] ?? null)) {
            (new Persona())->elimina((int) $persona['id']);
        }
        return $this->vaiAllElenco($response);
    }

    private function form(Response $response, ?int $id, array $valori, array $errori, int $stato = 200): Response
    {
        $response->getBody()->write($this->view->render('admin/persone/form', [
            'id' => $id,
            'valori' => $valori,
            'errori' => $errori,
        ]));
        return $response->withStatus($stato);
    }

    private function trovaOppure404(Request $request, array $args): array
    {
        $persona = (new Persona())->trova((int) $args['id']);
        if ($persona === null) {
            throw new HttpNotFoundException($request);
        }
        return $persona;
    }

    private function vaiAllElenco(Response $response): Response
    {
        return $response->withHeader('Location', APP_BASE_PATH . '/admin/persone')->withStatus(302);
    }
}

<?php

namespace Controller;

use League\Plates\Engine;
use Model\Glossario;
use PDOException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpBadRequestException;
use Slim\Exception\HttpNotFoundException;
use Util\Csrf;

class AdminGlossarioController
{
    public function __construct(private Engine $view)
    {
    }

    public function elenco(Request $request, Response $response): Response
    {
        $response->getBody()->write($this->view->render('admin/glossario/elenco', [
            'termini' => (new Glossario())->tutti(),
        ]));
        return $response;
    }

    public function nuovo(Request $request, Response $response): Response
    {
        return $this->form($response, ['termine' => '', 'definizione' => ''], '/admin/glossario/nuovo');
    }

    public function crea(Request $request, Response $response): Response
    {
        $this->controllaCsrf($request);
        return $this->salva($request, $response, null);
    }

    public function modifica(Request $request, Response $response, array $args): Response
    {
        $voce = $this->trovaO404($request, $args);
        return $this->form($response, $voce, "/admin/glossario/{$voce['id']}/modifica");
    }

    public function aggiorna(Request $request, Response $response, array $args): Response
    {
        $this->controllaCsrf($request);
        $voce = $this->trovaO404($request, $args);
        return $this->salva($request, $response, (int) $voce['id']);
    }

    public function elimina(Request $request, Response $response, array $args): Response
    {
        $this->controllaCsrf($request);
        $voce = $this->trovaO404($request, $args);
        (new Glossario())->elimina((int) $voce['id']);
        return $this->tornaAllElenco($response);
    }

    // Controlla i dati, poi crea (id null) o aggiorna la voce
    private function salva(Request $request, Response $response, ?int $id): Response
    {
        $dati = (array) $request->getParsedBody();
        $voce = [
            'termine' => trim((string) ($dati['termine'] ?? '')),
            'definizione' => trim((string) ($dati['definizione'] ?? '')),
        ];

        $errori = [];
        if ($voce['termine'] === '') {
            $errori[] = 'Il termine è obbligatorio.';
        } elseif (preg_match('/^.{1,100}$/u', $voce['termine']) !== 1) {
            $errori[] = 'Il termine può avere al massimo 100 caratteri.';
        }
        if ($voce['definizione'] === '') {
            $errori[] = 'La definizione è obbligatoria.';
        } elseif (strlen($voce['definizione']) > 65535) {
            $errori[] = 'La definizione è troppo lunga.';
        }

        if (!$errori) {
            try {
                if ($id === null) {
                    (new Glossario())->crea($voce['termine'], $voce['definizione']);
                } else {
                    (new Glossario())->aggiorna($id, $voce['termine'], $voce['definizione']);
                }
                return $this->tornaAllElenco($response);
            } catch (PDOException $e) {
                // 23000: violazione di un vincolo, qui il termine unico
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errori[] = 'Questo termine esiste già.';
            }
        }

        $azione = $id === null ? '/admin/glossario/nuovo' : "/admin/glossario/$id/modifica";
        return $this->form($response->withStatus(422), $voce, $azione, $errori);
    }

    private function form(Response $response, array $voce, string $azione, array $errori = []): Response
    {
        $response->getBody()->write($this->view->render('admin/glossario/form', [
            'voce' => $voce,
            'azione' => $azione,
            'errori' => $errori,
        ]));
        return $response;
    }

    private function trovaO404(Request $request, array $args): array
    {
        return (new Glossario())->trova((int) $args['id']) ?? throw new HttpNotFoundException($request);
    }

    private function controllaCsrf(Request $request): void
    {
        if (!Csrf::valido()) {
            throw new HttpBadRequestException($request, 'Token CSRF non valido');
        }
    }

    private function tornaAllElenco(Response $response): Response
    {
        return $response->withHeader('Location', APP_BASE_PATH . '/admin/glossario')->withStatus(302);
    }
}

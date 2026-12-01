<?php

namespace Util;

use Model\Utente;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as NuovaResponse;

class Auth
{
    public static function avviaSessione(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'cookie_secure' => !empty($_SERVER['HTTPS']),
                'use_strict_mode' => true,
            ]);
        }
    }

    public static function login(string $username, string $password): bool
    {
        $utente = (new Utente())->trovaPerUsername($username);
        if ($utente === null || !password_verify($password, $utente['password'])) {
            return false;
        }

        self::avviaSessione();
        // Nuovo id di sessione dopo l'accesso, contro la session fixation
        session_regenerate_id(true);
        $_SESSION['utente_id'] = $utente['id'];
        return true;
    }

    public static function logout(): void
    {
        self::avviaSessione();
        $_SESSION = [];
        session_destroy();
    }

    public static function loggato(): bool
    {
        self::avviaSessione();
        return isset($_SESSION['utente_id']);
    }

    // Da aggiungere alle route riservate: ->add(Auth::middleware())
    public static function middleware(): \Closure
    {
        return function (Request $request, Handler $handler): Response {
            if (!Auth::loggato()) {
                return (new NuovaResponse(302))->withHeader('Location', APP_BASE_PATH . '/login');
            }
            return $handler->handle($request);
        };
    }
}

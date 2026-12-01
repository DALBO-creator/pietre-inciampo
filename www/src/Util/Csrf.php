<?php

namespace Util;

class Csrf
{
    private static function token(): string
    {
        Auth::avviaSessione();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    // Campo nascosto da inserire in ogni form POST
    public static function campo(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    // Senza argomento controlla il campo 'csrf' inviato in POST
    public static function valido(mixed $token = null): bool
    {
        $inviato = $token ?? $_POST['csrf'] ?? '';
        return is_string($inviato) && hash_equals(self::token(), $inviato);
    }
}

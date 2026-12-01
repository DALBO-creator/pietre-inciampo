<?php

namespace Model;

use Util\Database;

class Utente
{
    public function trovaPerUsername(string $username): ?array
    {
        $query = Database::get()->prepare('SELECT * FROM utenti WHERE username = ?');
        $query->execute([$username]);
        return $query->fetch() ?: null;
    }
}

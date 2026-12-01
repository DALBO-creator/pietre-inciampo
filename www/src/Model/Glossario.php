<?php

namespace Model;

use Util\Database;

class Glossario
{
    public function tutti(): array
    {
        return Database::get()->query('SELECT * FROM glossario ORDER BY termine')->fetchAll();
    }

    public function trova(int $id): ?array
    {
        $query = Database::get()->prepare('SELECT * FROM glossario WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function crea(string $termine, string $definizione): void
    {
        Database::get()
            ->prepare('INSERT INTO glossario (termine, definizione) VALUES (?, ?)')
            ->execute([$termine, $definizione]);
    }

    public function aggiorna(int $id, string $termine, string $definizione): void
    {
        Database::get()
            ->prepare('UPDATE glossario SET termine = ?, definizione = ? WHERE id = ?')
            ->execute([$termine, $definizione, $id]);
    }

    public function elimina(int $id): void
    {
        Database::get()->prepare('DELETE FROM glossario WHERE id = ?')->execute([$id]);
    }
}

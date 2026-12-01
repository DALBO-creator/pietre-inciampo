<?php

namespace Model;

use DateTime;
use Util\Database;

class Persona
{
    // Campi modificabili dal pannello, nell'ordine delle colonne
    public const CAMPI = [
        'cognome', 'nome', 'sesso', 'luogo_nascita', 'data_nascita',
        'luogo_morte', 'data_morte', 'biografia', 'indirizzo_pietra',
        'comune', 'lat', 'lng', 'url_fonte',
    ];

    // Lunghezza massima dei campi di testo (come nello schema)
    private const LUNGHEZZE = [
        'cognome' => 80, 'nome' => 80, 'luogo_nascita' => 100, 'luogo_morte' => 100,
        'indirizzo_pietra' => 150, 'comune' => 80, 'url_fonte' => 255,
    ];

    // Elenco alfabetico, filtrato per nome e/o cognome se $q non è vuoto
    public function tutte(?string $q = null): array
    {
        $q = trim((string) $q);
        if ($q === '') {
            $stmt = Database::get()->query('SELECT * FROM persone ORDER BY cognome, nome');
            return $stmt->fetchAll();
        }

        $cerca = '%' . $q . '%';
        $stmt = Database::get()->prepare(
            "SELECT * FROM persone
             WHERE CONCAT(nome, ' ', cognome) LIKE ? OR CONCAT(cognome, ' ', nome) LIKE ?
             ORDER BY cognome, nome"
        );
        $stmt->execute([$cerca, $cerca]);
        return $stmt->fetchAll();
    }

    public function trova(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM persone WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // Persone con coordinate, per la mappa della home
    public function conPietra(): array
    {
        $stmt = Database::get()->query(
            'SELECT id, nome, cognome, lat, lng FROM persone
             WHERE lat IS NOT NULL AND lng IS NOT NULL
             ORDER BY cognome, nome'
        );
        return $stmt->fetchAll();
    }

    public function crea(array $dati): int
    {
        $colonne = implode(', ', self::CAMPI);
        $segnaposto = implode(', ', array_fill(0, count(self::CAMPI), '?'));
        $stmt = Database::get()->prepare("INSERT INTO persone ($colonne) VALUES ($segnaposto)");
        $stmt->execute($this->valori($dati));
        return (int) Database::get()->lastInsertId();
    }

    public function aggiorna(int $id, array $dati): void
    {
        $set = implode(', ', array_map(fn($c) => "$c = ?", self::CAMPI));
        $stmt = Database::get()->prepare("UPDATE persone SET $set WHERE id = ?");
        $stmt->execute([...$this->valori($dati), $id]);
    }

    public function elimina(int $id): void
    {
        $stmt = Database::get()->prepare('DELETE FROM persone WHERE id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Controlla i dati arrivati dal form.
     * Restituisce [dati puliti, errori]; i campi vuoti diventano null.
     */
    public function valida(array $input): array
    {
        $dati = [];
        $errori = [];

        foreach (self::CAMPI as $campo) {
            $valore = trim((string) ($input[$campo] ?? ''));
            $dati[$campo] = $valore === '' ? null : $valore;
        }

        foreach (['cognome' => 'Il cognome', 'nome' => 'Il nome'] as $campo => $etichetta) {
            if ($dati[$campo] === null) {
                $errori[] = "$etichetta è obbligatorio.";
            }
        }

        foreach (self::LUNGHEZZE as $campo => $max) {
            if ($dati[$campo] !== null && mb_strlen($dati[$campo]) > $max) {
                $errori[] = "Il campo $campo può avere al massimo $max caratteri.";
            }
        }

        if ($dati['sesso'] !== null && !in_array($dati['sesso'], ['M', 'F'], true)) {
            $errori[] = 'Il sesso deve essere M o F.';
        }

        foreach (['data_nascita' => 'di nascita', 'data_morte' => 'di morte'] as $campo => $etichetta) {
            if ($dati[$campo] !== null && !$this->dataValida($dati[$campo])) {
                $errori[] = "La data $etichetta non è valida.";
            }
        }
        if ($dati['data_nascita'] !== null && $dati['data_morte'] !== null
            && $this->dataValida($dati['data_nascita']) && $this->dataValida($dati['data_morte'])
            && $dati['data_morte'] < $dati['data_nascita']) {
            $errori[] = 'La data di morte non può essere prima della data di nascita.';
        }

        if (($dati['lat'] === null) !== ($dati['lng'] === null)) {
            $errori[] = 'Inserisci sia la latitudine sia la longitudine, oppure nessuna delle due.';
        }
        foreach (['lat' => 90, 'lng' => 180] as $campo => $limite) {
            if ($dati[$campo] === null) {
                continue;
            }
            $dati[$campo] = str_replace(',', '.', $dati[$campo]);
            if (!is_numeric($dati[$campo]) || abs((float) $dati[$campo]) > $limite) {
                $errori[] = "Il valore di $campo deve essere un numero tra -$limite e $limite.";
            }
        }

        if ($dati['url_fonte'] !== null
            && (!filter_var($dati['url_fonte'], FILTER_VALIDATE_URL)
                || !preg_match('#^https?://#i', $dati['url_fonte']))) {
            $errori[] = "L'indirizzo della fonte deve essere un link che inizia con http:// o https://.";
        }

        return [$dati, $errori];
    }

    private function dataValida(string $data): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $data);
        return $d !== false && $d->format('Y-m-d') === $data;
    }

    private function valori(array $dati): array
    {
        return array_map(fn($c) => $dati[$c] ?? null, self::CAMPI);
    }
}

<?php

namespace Model;

class PersonaRepository
{
    /*
     * Una voce per persona; la chiave è l'id usato in scheda.php?id=...
     * Date nel formato '1920-12-31'; null se il dato non si conosce.
     * 'percorso' è l'elenco delle tappe: ['Prima tappa', 'Seconda tappa'].
     * 'foto_pietra' e 'foto' elencano le immagini messe in public/img/:
     * [['file' => 'nome.jpg', 'didascalia' => 'Testo']]
     */
    private static function dati(): array
    {
        return [
            1 => [
                'cognome' => 'Cazzago',
                'nome' => 'Giacomo',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => null,
                'luogo_morte' => null,
                'data_morte' => null,
                'professione' => null,
                'residenza' => null,
                'categoria' => null,
                'data_arresto' => null,
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => [],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'Piazzale Garibaldi 14',
                'comune' => 'Brescia',
                'lat' => 45.5380,
                'lng' => 10.2130,
                'data_posa' => null,
                'url_fonte' => 'https://www.deportatibrescia.it/',
                'foto_pietra' => [],
                'foto' => [],
            ],
            2 => [
                'cognome' => 'Bertoli',
                'nome' => 'Raimondo',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => null,
                'luogo_morte' => null,
                'data_morte' => null,
                'professione' => null,
                'residenza' => null,
                'categoria' => null,
                'data_arresto' => null,
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => [],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'via dei Mille 9',
                'comune' => 'Brescia',
                'lat' => 45.5420,
                'lng' => 10.2150,
                'data_posa' => null,
                'url_fonte' => 'https://www.deportatibrescia.it/',
                'foto_pietra' => [],
                'foto' => [],
            ],
            3 => [
                'cognome' => 'Radaelli',
                'nome' => 'Luigi',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => null,
                'luogo_morte' => null,
                'data_morte' => null,
                'professione' => null,
                'residenza' => null,
                'categoria' => null,
                'data_arresto' => null,
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => [],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'via Grazie 44',
                'comune' => 'Brescia',
                'lat' => 45.5400,
                'lng' => 10.2190,
                'data_posa' => null,
                'url_fonte' => 'https://www.deportatibrescia.it/',
                'foto_pietra' => [],
                'foto' => [],
            ],
            4 => [
                'cognome' => 'Bessi',
                'nome' => 'Giacomo',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => null,
                'luogo_morte' => null,
                'data_morte' => null,
                'professione' => null,
                'residenza' => null,
                'categoria' => null,
                'data_arresto' => null,
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => [],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'via Castello 35',
                'comune' => 'Rudiano',
                'lat' => 45.4850,
                'lng' => 9.9360,
                'data_posa' => null,
                'url_fonte' => 'https://www.deportatibrescia.it/',
                'foto_pietra' => [],
                'foto' => [],
            ],
            5 => [
                'cognome' => 'Mottinelli',
                'nome' => 'Giacomo',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => null,
                'luogo_morte' => null,
                'data_morte' => null,
                'professione' => null,
                'residenza' => null,
                'categoria' => null,
                'data_arresto' => null,
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => [],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'via Ugo Foscolo 1',
                'comune' => 'Garda di Sonico',
                'lat' => 46.1700,
                'lng' => 10.3500,
                'data_posa' => null,
                'url_fonte' => 'https://www.deportatibrescia.it/',
                'foto_pietra' => [],
                'foto' => [],
            ],
        ];
    }

    // Elenco alfabetico, filtrato per nome o cognome se $q non è vuoto
    static function getPersone(string $q = ''): array
    {
        $persone = self::dati();
        if ($q !== '') {
            $persone = array_filter($persone, fn($p) =>
                mb_stripos($p['nome'] . ' ' . $p['cognome'], $q) !== false
                || mb_stripos($p['cognome'] . ' ' . $p['nome'], $q) !== false);
        }
        // uasort mantiene le chiavi, cioè gli id
        uasort($persone, fn($a, $b) => strcasecmp($a['cognome'] . ' ' . $a['nome'], $b['cognome'] . ' ' . $b['nome']));
        return $persone;
    }

    static function getPersonaByID(int $id): ?array
    {
        return self::dati()[$id] ?? null;
    }

    // Punti per la mappa: solo le persone che hanno le coordinate
    static function getPunti(array $persone): array
    {
        $punti = [];
        foreach ($persone as $id => $p) {
            if ($p['lat'] !== null && $p['lng'] !== null) {
                $punti[] = [
                    'lat' => $p['lat'],
                    'lng' => $p['lng'],
                    'titolo' => $p['nome'] . ' ' . $p['cognome'],
                    'url' => 'scheda.php?id=' . $id,
                ];
            }
        }
        return $punti;
    }
}

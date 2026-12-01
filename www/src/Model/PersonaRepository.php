<?php

namespace Model;

class PersonaRepository
{
    /*
     * Una voce per persona (coordinate approssimate, da OpenStreetMap); la chiave è l'id usato in scheda.php?id=...
     * Date nel formato '1920-12-31', o solo l'anno '1920'; null se il dato non si conosce.
     * 'assassinato' => true se lo dice la pietra.
     * 'percorso' è l'elenco delle tappe: ['Prima tappa', 'Seconda tappa'].
     * La prima 'foto_pietra' sostituisce la pietra disegnata.
     * 'foto_pietra' e 'foto' elencano le immagini messe in public/img/:
     * [['file' => 'nome.jpg', 'didascalia' => 'Testo']]
     */
    private static function dati(): array
    {
        return [
            1 => [
                'cognome' => 'Trebeschi',
                'nome' => 'Andrea',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => '1897',
                'luogo_morte' => null,
                'data_morte' => '1945-01-24',
                'assassinato' => true,
                'professione' => null,
                'residenza' => null,
                'categoria' => 'Politico',
                'data_arresto' => '1944-01-06',
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => ['Dachau', 'Mauthausen', 'Gusen'],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'Via delle Battaglie 50',
                'comune' => 'Brescia',
                'lat' => 45.54351,
                'lng' => 10.21756,
                'data_posa' => null,
                'url_fonte' => null,
                'foto_pietra' => [['file' => 'trebeschi-andrea-pietra.jpg', 'didascalia' => 'La pietra']],
                'foto' => [
                    ['file' => 'trebeschi-andrea-facciata.jpg', 'didascalia' => 'La facciata della casa'],
                    ['file' => 'trebeschi-andrea-cielo.jpg', 'didascalia' => 'Il cielo sopra la casa'],
                ],
            ],
            2 => [
                'cognome' => 'Carrara',
                'nome' => 'Roberto',
                'sesso' => 'M',
                'paternita' => null,
                'luogo_nascita' => null,
                'data_nascita' => '1915',
                'luogo_morte' => null,
                'data_morte' => '1944-12-11',
                'assassinato' => true,
                'professione' => null,
                'residenza' => null,
                'categoria' => 'Politico',
                'data_arresto' => '1944-09-30',
                'luogo_arresto' => null,
                'matricola' => null,
                'percorso' => ['Mauthausen'],
                'data_liberazione' => null,
                'biografia' => null,
                'indirizzo_pietra' => 'Contrada del Carmine 39',
                'comune' => 'Brescia',
                'lat' => 45.54332,
                'lng' => 10.21631,
                'data_posa' => null,
                'url_fonte' => null,
                'foto_pietra' => [['file' => 'carrara-roberto-pietra.jpg', 'didascalia' => 'La pietra']],
                'foto' => [
                    ['file' => 'carrara-roberto-facciata.jpg', 'didascalia' => 'La facciata della casa'],
                    ['file' => 'carrara-roberto-cielo.jpg', 'didascalia' => 'Il cielo sopra la casa'],
                ],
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

# Persona A - Persone (8 punti)
Branch: `feature/persone` · [Progetto comune](00_progetto.md)

## Attività
- [x] Tabella `persone` e model `Persona` (1)
- [x] `/persone`: elenco alfabetico e ricerca per nome (2)
- [x] `/persone/{id}`: dati, biografia, indirizzo, mappa, link alla fonte (2)
- [x] Admin persone: elenco, nuovo, modifica, elimina, con controllo dei dati (3)

## File
`Model/Persona.php`, `Controller/PersonaController.php`,
`Controller/AdminPersonaController.php`, `templates/persone/`,
`templates/admin/persone/`, `src/routes/persone.php`

## Dipendenze
- Da B: base, layout, mappa
- Da C: `Auth` e `Csrf` per la parte admin
- A B: `Persona::conPietra()`

## Finito quando
Elenco, ricerca, dettaglio e gestione funzionano; senza coordinate la pagina non dà errori.

## Note per C
Il codice di A usa `Auth::loggato(): bool`, `Csrf::campo()` (stampa l'input nascosto)
e `Csrf::valido($token)`, con il token inviato nel campo `csrf` del form.
Finché `Util\Auth` non esiste, `/admin/persone` rimanda a `/login`.

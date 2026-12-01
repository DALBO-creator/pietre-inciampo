# Persona A - Persone (8 punti)
Branch: `feature/persone` · [Progetto comune](00_progetto.md)

## Attività
- [ ] Tabella `persone` e model `Persona` (1)
- [ ] `/persone`: elenco alfabetico e ricerca per nome (2)
- [ ] `/persone/{id}`: dati, biografia, indirizzo, mappa, link alla fonte (2)
- [ ] Admin persone: elenco, nuovo, modifica, elimina, con controllo dei dati (3)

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

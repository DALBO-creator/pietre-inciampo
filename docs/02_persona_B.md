# Persona B - Base, grafica, home e mappa (8 punti)
Branch: `feature/base-mappa` · [Progetto comune](00_progetto.md)

## Attività
- [ ] `.env`, `index.php`, connessione al database, pagina 404 (1)
- [ ] Layout Plates, menu, CSS adatto anche al telefono (3)
- [ ] Home con introduzione (1)
- [ ] Mappa riutilizzabile per home e dettaglio (2)
- [ ] Dati reali e coordinate in `db-init/02_seed.sql` (1)

## File
`public/index.php`, `Util/Database.php`, `Controller/HomeController.php`,
`templates/layout.php`, `templates/home.php`, `templates/partials/mappa.php`,
`public/css/style.css`, `public/js/mappa.js`, `src/routes/public.php`

## Dati iniziali (da ricontrollare sul sito)
- Giacomo Cazzago, Piazzale Garibaldi 14, Brescia
- Raimondo Bertoli, via dei Mille 9, Brescia
- Luigi Radaelli, via Grazie 44, Brescia
- Giacomo Bessi, via Castello 35, Rudiano
- Giacomo Mottinelli, via Ugo Foscolo 1, Garda di Sonico

## Dipendenze
- La base e il layout vanno consegnati per primi
- Da A: `Persona::conPietra()` (prima si usano punti finti)

## Finito quando
La home mostra la mappa con i punti cliccabili e il sito si legge bene su telefono.

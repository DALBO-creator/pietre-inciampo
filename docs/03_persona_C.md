# Persona C - Accesso e glossario (8 punti)
Branch: `feature/admin-glossario` · [Progetto comune](00_progetto.md)

## Attività
- [x] Login, logout, protezione di `/admin` e token CSRF (3)
- [x] Pannello admin (1)
- [x] Pagina `/glossario`, tabella e termini (1)
- [x] Admin glossario: elenco, nuovo, modifica, elimina (3)

## File
`Util/Auth.php`, `Util/Csrf.php`, `Model/Utente.php`, `Model/Glossario.php`,
`Controller/AuthController.php`, `Controller/GlossarioController.php`,
`Controller/AdminGlossarioController.php`, `templates/glossario/`,
`templates/admin/`, `src/routes/admin.php` (login, pannello, glossario)

## Termini iniziali
Pietra d'inciampo, deportato, lager, IMI, ANED, triangoli colorati
(https://www.deportatibrescia.it/fonti-di-ricerca/glossario/)

## Uso di `Auth` e `Csrf` (per A)
- Route riservate: `->add(\Util\Auth::middleware())` sulla route o sul gruppo
- Nei form POST: `<?= \Util\Csrf::campo() ?>`
- Nel controller, prima di modificare i dati: se `!Csrf::valido()` rispondere con errore 400

## Dipendenze
- Da B: base e layout
- Ad A: `Auth` e `Csrf`, da consegnare presto

## Finito quando
Solo chi ha fatto il login entra in `/admin` e il glossario si gestisce dal pannello.
La password di prova `admin123` va cambiata prima di pubblicare.

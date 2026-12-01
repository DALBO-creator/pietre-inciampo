# Persona C - Accesso e glossario (8 punti)
Branch: `feature/admin-glossario` · [Progetto comune](00_progetto.md)

## Attività
- [ ] Login, logout, protezione di `/admin` e token CSRF (3)
- [ ] Pannello admin (1)
- [ ] Pagina `/glossario`, tabella e termini (1)
- [ ] Admin glossario: elenco, nuovo, modifica, elimina (3)

## File
`Util/Auth.php`, `Util/Csrf.php`, `Model/Utente.php`, `Model/Glossario.php`,
`Controller/AuthController.php`, `Controller/GlossarioController.php`,
`Controller/AdminGlossarioController.php`, `templates/glossario/`,
`templates/admin/`, `src/routes/admin.php` (login, pannello, glossario)

## Termini iniziali
Pietra d'inciampo, deportato, lager, IMI, ANED, triangoli colorati
(https://www.deportatibrescia.it/fonti-di-ricerca/glossario/)

## Dipendenze
- Da B: base e layout
- Ad A: `Auth` e `Csrf`, da consegnare presto

## Finito quando
Solo chi ha fatto il login entra in `/admin` e il glossario si gestisce dal pannello.
La password di prova `admin123` va cambiata prima di pubblicare.

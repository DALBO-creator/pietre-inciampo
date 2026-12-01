# Pietre d'inciampo - Progetto comune

Divisione del lavoro: [Persona A](01_persona_A.md), [Persona B](02_persona_B.md), [Persona C](03_persona_C.md).

## Pagine
| URL | Pagina | Responsabile |
|---|---|---|
| `/` | Home con introduzione e mappa | B |
| `/persone` | Elenco alfabetico con ricerca (`?q=`) | A |
| `/persone/{id}` | Dettaglio persona | A |
| `/glossario` | Glossario | C |
| `/login`, `/logout`, `/admin` | Accesso e pannello | C |
| `/admin/persone` | Gestione persone | A |
| `/admin/glossario` | Gestione glossario | C |

## Tecnologie
PHP, Slim, Plates, MariaDB, Docker. Mappa con Leaflet e OpenStreetMap.
Codice semplice: controller → model → template.

## Database
- `utenti`: già presente
- `persone`: id, cognome, nome, sesso, luogo_nascita, data_nascita,
  luogo_morte, data_morte, biografia, indirizzo_pietra, comune, lat, lng, url_fonte
- `glossario`: id, termine (unico), definizione

## Nomi da rispettare
- `templates/layout.php`: parametro `title`, sezioni `content` e `scripts`
- `templates/partials/mappa.php`: riceve `punti` (lat, lng, titolo, url)
- Model `Persona`: `tutte($q)`, `trova($id)`, `conPietra()`, `crea()`, `aggiorna()`, `elimina()`
- `Util\Database::get()`, `Util\Auth`, `Util\Csrf::campo()`, `Util\Csrf::valido()`
- Route in `src/routes/`: `public.php`, `persone.php`, `admin.php`

## Regole
- Un branch a testa, pull request verso `main`
- Query sempre preparate, output con `$this->e()`, token CSRF nei form
- Link e redirect rispettano `APP_BASE_PATH`

## Fonti
- https://www.deportatibrescia.it/ (licenza CC BY-NC-ND 4.0: scrivere testi propri
  e linkare la scheda, oppure chiedere il permesso ad ANED)
- Esempi: https://maps.stadt-salzburg.at/ e https://stolpersteine.wdr.de/web/en/

## Test finale
- Tutte le pagine si aprono; ricerca e mappa funzionano
- `/admin` senza login rimanda a `/login`
- Inserimento, modifica ed eliminazione di persone e termini
- Un id inesistente mostra la pagina 404

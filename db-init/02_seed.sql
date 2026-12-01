-- Dati iniziali del progetto
-- Questo file viene eseguito automaticamente al primo avvio del container database.

-- Utente admin di prova (password: admin123)
-- Per generare un nuovo hash esegui:
--   docker exec <PROJECT_NAME>_web php -r "echo password_hash('nuova_password', PASSWORD_DEFAULT);"
INSERT INTO utenti (username, password, nome) VALUES
    ('admin', '$2y$10$OJdqC5xuz09fJK3WrV7wZOsbgLMrHT2iqaKEPHOmH6li/Hu6wYm/.', 'Amministratore');

-- Persone con pietra d'inciampo. Date e biografie da completare con testi propri
-- dalla scheda sul sito; coordinate approssimate, da ricontrollare.
INSERT INTO persone (cognome, nome, sesso, indirizzo_pietra, comune, lat, lng, url_fonte) VALUES
    ('Cazzago',    'Giacomo',   'M', 'Piazzale Garibaldi 14', 'Brescia',        45.5380, 10.2130, 'https://www.deportatibrescia.it/'),
    ('Bertoli',    'Raimondo',  'M', 'via dei Mille 9',       'Brescia',        45.5420, 10.2150, 'https://www.deportatibrescia.it/'),
    ('Radaelli',   'Luigi',     'M', 'via Grazie 44',         'Brescia',        45.5400, 10.2190, 'https://www.deportatibrescia.it/'),
    ('Bessi',      'Giacomo',   'M', 'via Castello 35',       'Rudiano',        45.4850, 9.9360,  'https://www.deportatibrescia.it/'),
    ('Mottinelli', 'Giacomo',   'M', 'via Ugo Foscolo 1',     'Garda di Sonico', 46.1700, 10.3500, 'https://www.deportatibrescia.it/');

-- Glossario: definizioni scritte con parole proprie.
INSERT INTO glossario (termine, definizione) VALUES
    ('Pietra d''inciampo', 'Piccola targa di ottone posata nel marciapiede, di solito davanti all''ultima casa scelta liberamente da una persona perseguitata dal nazifascismo. È un progetto dell''artista tedesco Gunter Demnig.'),
    ('Deportato', 'Persona arrestata e trasferita con la forza lontano da casa. Durante la seconda guerra mondiale migliaia di italiani furono deportati nei campi nazisti, per motivi politici o razziali.'),
    ('Lager', 'Parola tedesca che indica il campo di prigionia. Sotto il nazismo i Lager furono luoghi di detenzione, lavoro forzato e sterminio.'),
    ('IMI', 'Internati Militari Italiani: i soldati italiani catturati dai tedeschi dopo l''8 settembre 1943 che, rifiutando di continuare a combattere al loro fianco, furono chiusi nei campi e costretti a lavorare.'),
    ('ANED', 'Associazione Nazionale Ex Deportati nei campi nazisti. Riunisce i sopravvissuti e i familiari dei deportati e ne custodisce la memoria.'),
    ('Triangoli colorati', 'Contrassegni di stoffa cuciti sulla divisa dei prigionieri per indicare il motivo dell''internamento: per esempio rosso per i politici, verde per i criminali comuni, rosa per gli omosessuali. Per gli ebrei si usava il giallo.');

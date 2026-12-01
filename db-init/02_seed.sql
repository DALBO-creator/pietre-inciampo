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

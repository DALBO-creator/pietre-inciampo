-- Schema del progetto: sostituisci con le tue tabelle
-- Encoding: utf8mb4 (Unicode completo)

-- Esempio: tabella utenti (spesso utile come punto di partenza)
CREATE TABLE IF NOT EXISTS utenti
(
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    nome       VARCHAR(80)  NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS persone
(
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cognome          VARCHAR(80)  NOT NULL,
    nome             VARCHAR(80)  NOT NULL,
    sesso            CHAR(1)      NULL,
    luogo_nascita    VARCHAR(100) NULL,
    data_nascita     DATE         NULL,
    luogo_morte      VARCHAR(100) NULL,
    data_morte       DATE         NULL,
    biografia        TEXT         NULL,
    indirizzo_pietra VARCHAR(150) NULL,
    comune           VARCHAR(80)  NULL,
    lat              DECIMAL(9,6) NULL,
    lng              DECIMAL(9,6) NULL,
    url_fonte        VARCHAR(255) NULL
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS glossario
(
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    termine     VARCHAR(100) NOT NULL UNIQUE,
    definizione TEXT         NOT NULL
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Aggiungi qui le altre tabelle del progetto...

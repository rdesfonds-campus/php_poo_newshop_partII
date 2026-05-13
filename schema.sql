-- ============================================================
--  C7 — BDD : schéma SQL de la boutique
--  À importer dans MySQL avant de lancer le projet
-- ============================================================

CREATE DATABASE IF NOT EXISTS boutique
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE boutique;

-- Table catégories
CREATE TABLE IF NOT EXISTS categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom  VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table produits
CREATE TABLE IF NOT EXISTS produits (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(200) NOT NULL,
  prix         DECIMAL(10,2) UNSIGNED NOT NULL,
  stock        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  categorie_id INT UNSIGNED NOT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---- Données de test ----
INSERT INTO categories (nom, slug) VALUES
  ('Romans',      'romans'),
  ('Informatique','informatique'),
  ('Sciences',    'sciences');

INSERT INTO produits (nom, prix, stock, categorie_id) VALUES
  ('Harry Potter — T1',          12.50, 15, 1),
  ('Le Seigneur des Anneaux',    22.00,  8, 1),
  ('Dune',                        9.99, 20, 1),
  ('PHP 8 : cours et exercices', 34.90,  5, 2),
  ('Clean Code',                 28.00,  3, 2),
  ('Une brève histoire du temps', 9.50, 12, 3);

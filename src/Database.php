<?php

// ============================================================
//  C7 — Persister les données en session et BDD
//  Connexion PDO centralisée (singleton)
// ============================================================

class Database
{
    private static ?PDO $instance = null;

    /**
     * Retourne l'unique instance PDO (pattern Singleton).
     * Les options activent le mode exception et le fetch associatif.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                $_ENV['DB_HOST'] ?? 'localhost',
                $_ENV['DB_NAME'] ?? 'boutique'
            );

            self::$instance = new PDO(
                $dsn,
                $_ENV['DB_USER'] ?? 'admin',
                $_ENV['DB_PASS'] ?? 'root',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }

        return self::$instance;
    }
}

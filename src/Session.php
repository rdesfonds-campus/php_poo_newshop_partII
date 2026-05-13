<?php

// ============================================================
//  C7 — Session : gestion du panier en $_SESSION
// ============================================================

class Session
{
    /**
     * Démarre la session si elle n'est pas déjà active.
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Lire une valeur de session */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /** Écrire une valeur de session */
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /** Supprimer une clé */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /** Ajouter un article au panier stocké en session */
    public static function addToCart(int $productId, int $qte = 1): void
    {
        $panier = self::get('panier', []);

        if (isset($panier[$productId])) {
            $panier[$productId] += $qte;   // incrémenter si déjà présent
        } else {
            $panier[$productId] = $qte;
        }

        self::set('panier', $panier);
    }

    /** Retourne le panier complet ['id' => qte, ...] */
    public static function getCart(): array
    {
        return self::get('panier', []);
    }

    /** Vider le panier */
    public static function clearCart(): void
    {
        self::remove('panier');
    }
}

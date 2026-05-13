<?php

// ============================================================
//  C10 — Pattern Repository
//  Toute la logique SQL est ici. Le Controller/Service ne touche
//  jamais PDO directement → séparation des responsabilités.
// ============================================================

class ProductRepository
{
    private PDO $pdo;

    /**
     * Injection de dépendance : PDO est fourni par l'appelant.
     * Cela facilite les tests (on peut injecter un mock).
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ---------- READ ----------

    /** Récupère tous les produits avec leur catégorie */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT p.*, c.id AS cat_id, c.nom AS cat_nom, c.slug AS cat_slug
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             ORDER BY p.nom'
        );

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    /** Récupère un produit par son id — retourne null si introuvable */
    public function find(int $id): ?Product
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, c.id AS cat_id, c.nom AS cat_nom, c.slug AS cat_slug
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             WHERE p.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    /** Produits d'une catégorie donnée */
    public function findByCategory(int $categoryId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, c.id AS cat_id, c.nom AS cat_nom, c.slug AS cat_slug
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             WHERE p.categorie_id = :cat_id
             ORDER BY p.prix'
        );
        $stmt->execute([':cat_id' => $categoryId]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    // ---------- WRITE ----------

    /** Insère un nouveau produit et retourne son id */
    public function save(Product $product): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO produits (nom, prix, stock, categorie_id)
             VALUES (:nom, :prix, :stock, :cat_id)'
        );
        $stmt->execute([
            ':nom'    => $product->getNom(),
            ':prix'   => $product->getPrix(),
            ':stock'  => $product->getStock(),
            ':cat_id' => $product->getCategorie()->getId(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** Met à jour un produit existant */
    public function update(Product $product): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE produits
             SET nom = :nom, prix = :prix, stock = :stock
             WHERE id = :id'
        );
        $stmt->execute([
            ':nom'   => $product->getNom(),
            ':prix'  => $product->getPrix(),
            ':stock' => $product->getStock(),
            ':id'    => $product->getId(),
        ]);
    }

    /** Supprime un produit */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM produits WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    // ---------- HYDRATATION ----------

    /**
     * Transforme un tableau associatif (ligne SQL) en objet Product.
     * C'est le rôle central du Repository : mapper BDD ↔ Objet.
     */
    private function hydrate(array $row): Product
    {
        $categorie = new Category(
            (int) $row['cat_id'],
            $row['cat_nom'],
            $row['cat_slug']
        );

        return new Product(
            (int)   $row['id'],
            (string)$row['nom'],
            (float) $row['prix'],
            (int)   $row['stock'],
            $categorie
        );
    }
}

<?php

// ============================================================
//  C8 — Définir des classes : Product
//  Démontre : constructeur, encapsulation, types stricts, setter validant
// ============================================================

class Product
{
    private int      $id;
    private string   $nom;
    private float    $prix;
    private int      $stock;
    private Category $categorie;  // Composition (C9)

    public function __construct(
        int      $id,
        string   $nom,
        float    $prix,
        int      $stock,
        Category $categorie
    ) {
        $this->id        = $id;
        $this->nom       = $nom;
        $this->categorie = $categorie;

        // Passer par les setters pour valider dès la construction
        $this->setPrix($prix);
        $this->setStock($stock);
    }

    // ---------- Getters ----------
    public function getId(): int
    {
        return $this->id;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrix(): float
    {
        return $this->prix;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function getCategorie(): Category
    {
        return $this->categorie;
    }

    // ---------- Setters avec validation ----------
    public function setPrix(float $prix): void
    {
        if ($prix < 0) {
            throw new InvalidArgumentException('Le prix ne peut pas être négatif.');
        }
        $this->prix = round($prix, 2);
    }

    public function setStock(int $stock): void
    {
        if ($stock < 0) {
            throw new InvalidArgumentException('Le stock ne peut pas être négatif.');
        }
        $this->stock = $stock;
    }

    /** Vérifie si le produit est disponible */
    public function isDisponible(): bool
    {
        return $this->stock > 0;
    }

    /** Prix formaté pour l'affichage */
    public function getPrixFormate(): string
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    public function __toString(): string
    {
        return sprintf(
            'Product(id=%d, nom="%s", prix=%.2f, stock=%d)',
            $this->id,
            $this->nom,
            $this->prix,
            $this->stock
        );
    }
}

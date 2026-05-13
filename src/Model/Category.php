<?php

// ============================================================
//  C8 — Définir des classes : Category
//  Encapsulation : propriétés privées + getters/setters typés
// ============================================================

class Category
{
    private int    $id;
    private string $nom;
    private string $slug;

    public function __construct(int $id, string $nom, string $slug = '')
    {
        $this->id   = $id;
        $this->nom  = $nom;
        $this->slug = $slug ?: strtolower(str_replace(' ', '-', $nom));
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
    public function getSlug(): string
    {
        return $this->slug;
    }

    // ---------- Setter avec validation ----------
    public function setNom(string $nom): void
    {
        if (trim($nom) === '') {
            throw new InvalidArgumentException('Le nom de catégorie ne peut pas être vide.');
        }
        $this->nom  = $nom;
        $this->slug = strtolower(str_replace(' ', '-', $nom));
    }

    /** Représentation lisible pour le debug */
    public function __toString(): string
    {
        return sprintf('Category(id=%d, nom="%s")', $this->id, $this->nom);
    }
}

<?php

// ============================================================
//  C9 — Faire interagir des objets
//  CartItem contient un Product  →  Cart contient des CartItem
//  Démontre la composition et les collections d'objets
// ============================================================

class CartItem
{
    private Product $product;
    private int     $quantite;

    public function __construct(Product $product, int $quantite = 1)
    {
        if ($quantite < 1) {
            throw new InvalidArgumentException('La quantité doit être ≥ 1.');
        }
        $this->product  = $product;
        $this->quantite = $quantite;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }
    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function addQuantite(int $qte): void
    {
        $this->quantite += $qte;
    }

    /** Sous-total de cette ligne */
    public function getSousTotal(): float
    {
        return round($this->product->getPrix() * $this->quantite, 2);
    }
}

// ============================================================

class Cart
{
    /** @var CartItem[] items indexés par product id */
    private array $items = [];

    /**
     * Ajoute un produit au panier.
     * Si le produit est déjà présent, incrémente la quantité.
     */
    public function addProduct(Product $product, int $qte = 1): void
    {
        $id = $product->getId();

        if (isset($this->items[$id])) {
            $this->items[$id]->addQuantite($qte);
        } else {
            $this->items[$id] = new CartItem($product, $qte);
        }
    }

    /** Retirer un produit du panier */
    public function removeProduct(int $productId): void
    {
        unset($this->items[$productId]);
    }

    /** Calcul du total toutes lignes confondues */
    public function getTotal(): float
    {
        return array_sum(
            array_map(fn (CartItem $item) => $item->getSousTotal(), $this->items)
        );
    }

    /** Total formaté */
    public function getTotalFormate(): string
    {
        return number_format($this->getTotal(), 2, ',', ' ') . ' €';
    }

    /** Nombre total d'articles (somme des quantités) */
    public function getNbArticles(): int
    {
        return array_sum(
            array_map(fn (CartItem $item) => $item->getQuantite(), $this->items)
        );
    }

    /** Vide le panier */
    public function clear(): void
    {
        $this->items = [];
    }

    /** @return CartItem[] */
    public function getItems(): array
    {
        return $this->items;
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }
}

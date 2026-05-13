<?php

// ============================================================
//  C11 — Pattern MVC : ProductController
//  Le Controller :
//    1. Reçoit la requête (via le Router)
//    2. Interroge le Repository (Model)
//    3. Passe les données à la View
// ============================================================

class ProductController
{
    private ProductRepository $repo;

    public function __construct()
    {
        // Injection du Repository avec la connexion PDO centralisée
        $this->repo = new ProductRepository(Database::getInstance());
    }

    // ---------- Action : liste des produits ----------
    public function index(): void
    {
        $produits = $this->repo->findAll();
        $titre    = 'Catalogue';

        // Rend la vue en lui passant les variables
        $this->render('product/index', compact('produits', 'titre'));
    }

    // ---------- Action : détail d'un produit ----------
    public function show(string $id): void
    {
        $produit = $this->repo->find((int) $id);

        if ($produit === null) {
            http_response_code(404);
            $this->render('errors/404', ['titre' => 'Produit introuvable']);
            return;
        }

        $titre = $produit->getNom();
        $this->render('product/show', compact('produit', 'titre'));
    }

    // ---------- Action : ajouter au panier ----------
    public function addToCart(): void
    {
        Session::start();
        $id  = (int) ($_POST['product_id'] ?? 0);
        $qte = (int) ($_POST['qte']        ?? 1);

        if ($id > 0 && $qte > 0) {
            Session::addToCart($id, $qte);
        }

        // Redirection POST → GET (pattern PRG)
        header('Location: /products');
        exit;
    }

    // ---------- Méthode helper : rendu de vue ----------
    private function render(string $view, array $data = []): void
    {
        // Extraire les variables dans la portée locale
        extract($data);
        $viewFile = __DIR__ . "/../View/{$view}.php";

        if (!file_exists($viewFile)) {
            throw new RuntimeException("Vue introuvable : {$view}");
        }

        // Layout global qui inclut la vue
        require __DIR__ . '/../View/layout.php';
    }
    public function cart(): void
    {
        Session::start();
        $panier = Session::getCart();           // ['id' => qte, ...]
        $cart   = new Cart();

        foreach ($panier as $productId => $qte) {
            $produit = $this->repo->find($productId);
            if ($produit !== null) {
                $cart->addProduct($produit, $qte);
            }
        }

        $titre = 'Mon panier';
        $this->render('cart/index', compact('cart', 'titre'));
    }
}

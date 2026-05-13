<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titre ?? 'Boutique') ?></title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: sans-serif; background: #f5f5f5; color: #222; }
    header { background: #1a1a2e; color: white; padding: 1rem 2rem;
             display: flex; justify-content: space-between; align-items: center; }
    header a { color: white; text-decoration: none; font-size: 1.2rem; font-weight: bold; }
    nav a { color: #aaa; text-decoration: none; margin-left: 1rem; }
    nav a:hover { color: white; }
    main { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
    .badge-cart {
      background: #e63946; color: white; border-radius: 50%;
      padding: 2px 7px; font-size: 12px; margin-left: 4px;
    }
  </style>
</head>
<body>
  <header>
    <a href="/products">🛍 Boutique PHP/POO</a>
    <nav>
      <a href="/products">Catalogue</a>
      <?php
        // Affiche le nombre d'articles en session dans le header
        Session::start();
  $cartCount = array_sum(Session::getCart());
  ?>
      <a href="/cart">
        Panier
        <?php if ($cartCount > 0): ?>
          <span class="badge-cart"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>
    </nav>
  </header>

  <main>
    <?php require $viewFile; ?>
  </main>
</body>
</html>

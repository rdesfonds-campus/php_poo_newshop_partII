<?php // View/product/show.php — détail produit?>

<a href="/products" style="color:#888; text-decoration:none; font-size:14px;">← Retour au catalogue</a>

<div style="background:white; border-radius:8px; padding:2rem; margin-top:1rem;
            max-width:600px; box-shadow:0 1px 4px rgba(0,0,0,.08);">

  <p style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.5rem;">
    <?= htmlspecialchars($produit->getCategorie()->getNom()) ?>
  </p>

  <h1 style="font-size:1.8rem; margin-bottom:.75rem;">
    <?= htmlspecialchars($produit->getNom()) ?>
  </h1>

  <p style="font-size:2rem; font-weight:700; color:#e63946; margin-bottom:1rem;">
    <?= $produit->getPrixFormate() ?>
  </p>

  <p style="margin-bottom:1.5rem; color:<?= $produit->isDisponible() ? '#2d6a4f' : '#c1121f' ?>;">
    <?= $produit->isDisponible()
          ? '✔ En stock — ' . $produit->getStock() . ' disponibles'
          : '✘ Rupture de stock' ?>
  </p>

  <?php if ($produit->isDisponible()): ?>
    <form method="POST" action="/cart/add" style="display:flex; gap:.75rem;">
      <input type="hidden" name="product_id" value="<?= $produit->getId() ?>">
      <input type="number" name="qte" value="1" min="1" max="<?= $produit->getStock() ?>"
             style="width:70px; padding:.5rem; border:1px solid #ddd; border-radius:4px;">
      <button type="submit"
        style="flex:1; padding:.5rem 1rem; background:#1a1a2e; color:white;
               border:none; border-radius:4px; cursor:pointer; font-size:1rem;">
        Ajouter au panier
      </button>
    </form>
  <?php endif; ?>
</div>

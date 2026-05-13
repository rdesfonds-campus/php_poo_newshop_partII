<?php // View/product/index.php — C11 : la View n'a aucune logique SQL?>

<h2 style="margin-bottom:1.5rem;">Catalogue</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:1.25rem;">
  <?php foreach ($produits as $produit): ?>
    <div style="background:white; border-radius:8px; padding:1.25rem;
                box-shadow:0 1px 4px rgba(0,0,0,.08);">

      <p style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:.05em;">
        <?= htmlspecialchars($produit->getCategorie()->getNom()) ?>
      </p>

      <h3 style="margin:.25rem 0 .75rem; font-size:1rem;">
        <a href="/products/<?= $produit->getId() ?>"
           style="text-decoration:none; color:#1a1a2e;">
          <?= htmlspecialchars($produit->getNom()) ?>
        </a>
      </h3>

      <p style="font-size:1.3rem; font-weight:700; color:#e63946; margin-bottom:.75rem;">
        <?= $produit->getPrixFormate() ?>
      </p>

      <p style="font-size:12px; color:<?= $produit->isDisponible() ? '#2d6a4f' : '#c1121f' ?>; margin-bottom:1rem;">
        <?= $produit->isDisponible()
              ? 'En stock (' . $produit->getStock() . ')'
              : 'Rupture de stock' ?>
      </p>

      <?php if ($produit->isDisponible()): ?>
        <form method="POST" action="/cart/add">
          <input type="hidden" name="product_id" value="<?= $produit->getId() ?>">
          <input type="hidden" name="qte"        value="1">
          <button type="submit"
            style="width:100%; padding:.5rem; background:#1a1a2e; color:white;
                   border:none; border-radius:4px; cursor:pointer;">
            Ajouter au panier
          </button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

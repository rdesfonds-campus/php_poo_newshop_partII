<?php // View/cart/index.php?>
<h2 style="margin-bottom:1.5rem;">Mon panier</h2>

<?php if ($cart->isEmpty()): ?>
  <p style="color:#888;">Votre panier est vide. <a href="/products">Retour au catalogue</a></p>

<?php else: ?>
  <div style="background:white; border-radius:8px; padding:1.5rem; max-width:600px;
              box-shadow:0 1px 4px rgba(0,0,0,.08);">

    <?php foreach ($cart->getItems() as $item): ?>
      <div style="display:flex; justify-content:space-between; align-items:center;
                  padding:.75rem 0; border-bottom:1px solid #f0f0f0;">
        <div>
          <strong><?= htmlspecialchars($item->getProduct()->getNom()) ?></strong>
          <span style="color:#888; font-size:13px; margin-left:.5rem;">
            × <?= $item->getQuantite() ?>
          </span>
        </div>
        <span style="color:#e63946; font-weight:700;">
          <?= number_format($item->getSousTotal(), 2, ',', ' ') ?> €
        </span>
      </div>
    <?php endforeach; ?>

    <div style="display:flex; justify-content:space-between; margin-top:1rem;
                font-size:1.1rem; font-weight:700;">
      <span>Total</span>
      <span><?= $cart->getTotalFormate() ?></span>
    </div>
  </div>
<?php endif; ?>
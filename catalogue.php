<?php
require_once 'includes/config.php';
requireRole('client');
$pdo=getDB();
$boissons=$pdo->query("SELECT * FROM boissons WHERE actif=1 ORDER BY categorie,nom")->fetchAll();
$cats=array_unique(array_column($boissons,'categorie'));
$pageTitle='Catalogue — '.SITE_NAME;
$extraJs='catalogue';
$topIcon = '🍾'; $topTitle = 'Catalogue';
$topActions = '<button class="btn btn-primary" onclick="toggleCart()">🛒 Panier <span id="cartCountDesk" class="nav-badge" style="display:none">0</span></button>';
$extraJs = 'catalogue';
include 'includes/layout.php';
?>

<div class="page-wrap">
<?=flashMsg()?>

<!-- Recherche -->
<div class="search-bar">
  <input type="text" class="search-input" placeholder="Rechercher..." oninput="searchBoissons(this.value)">
</div>

<!-- Filtres catégories -->
<div class="filters-bar">
  <button class="filter-btn active" onclick="filterCat('',this)">Tout</button>
  <?php foreach($cats as $cat):?>
    <button class="filter-btn" onclick="filterCat('<?=htmlspecialchars($cat)?>',this)"><?=categoryEmoji($cat)?> <?=htmlspecialchars($cat)?></button>
  <?php endforeach;?>
</div>

<!-- Grille produits -->
<div class="products-grid">
<?php foreach($boissons as $b):?>
<div class="product-card" data-cat="<?=htmlspecialchars($b['categorie'])?>" data-nom="<?=strtolower(htmlspecialchars($b['nom']))?>">
  <div class="product-image">
    <span class="prod-emoji"><?=categoryEmoji($b['categorie'])?></span>
    <span class="product-category"><?=htmlspecialchars($b['categorie'])?></span>
  </div>
  <div class="product-info">
    <h4><?=htmlspecialchars($b['nom'])?></h4>
    <p class="prod-desc"><?=htmlspecialchars($b['description']?:'Boisson de qualité')?></p>
    <div class="price-grid">
      <div class="price-box price-box-casier">
        <div class="price-box-label">Casier</div>
        <div class="price-box-val"><?=formatMontant($b['prix_casier'])?></div>
        <div class="price-box-stock">Stock: <?=$b['stock_casiers']?></div>
      </div>
      <div class="price-box price-box-demi">
        <div class="price-box-label">Demi-casier</div>
        <div class="price-box-val"><?=formatMontant($b['prix_demi_casier'])?></div>
        <div class="price-box-stock">Stock: <?=$b['stock_demi_casiers']?></div>
      </div>
    </div>
    <div class="qty-controls">
      <div class="qty-row">
        <span class="qty-label">🗃️ Casier(s)</span>
        <div class="qty-group">
          <button class="qty-btn" onclick="changeQty(<?=$b['id']?>,'c',-1)">−</button>
          <span class="qty-val" id="qc-<?=$b['id']?>">0</span>
          <button class="qty-btn" onclick="changeQty(<?=$b['id']?>,'c',1)">+</button>
        </div>
      </div>
      <div class="qty-row">
        <span class="qty-label">📦 Demi-cas.</span>
        <div class="qty-group">
          <button class="qty-btn" onclick="changeQty(<?=$b['id']?>,'d',-1)">−</button>
          <span class="qty-val" id="qd-<?=$b['id']?>">0</span>
          <button class="qty-btn" onclick="changeQty(<?=$b['id']?>,'d',1)">+</button>
        </div>
      </div>
    </div>
    <button class="add-cart-btn" onclick="addToCart(<?=$b['id']?>,'<?=addslashes(htmlspecialchars($b['nom']))?>',<?=$b['prix_casier']?>,<?=$b['prix_demi_casier']?>,'<?=$b['categorie']?>')">🛒 Ajouter</button>
  </div>
</div>
<?php endforeach;?>
</div>
</div>

<!-- FAB mobile -->
<button class="cart-fab" onclick="toggleCart()">
  🛒<span class="cart-fab-count" id="cartCountFab" style="display:none">0</span>
</button>

<!-- Cart panel (desktop: côté droit | mobile: bottom sheet) -->
<div class="cart-overlay hidden" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-panel" id="cartPanel">
  <div class="cart-handle"></div>
  <div class="cart-head"><h3>🛒 Mon Panier</h3><button class="cart-close" onclick="toggleCart()">✕</button></div>
  <div class="cart-items" id="cartItems"><div class="empty-cart"><div style="font-size:44px">🛒</div><p>Panier vide</p></div></div>
  <div class="cart-foot">
    <div class="cart-total-line"><span>Total</span><strong id="cartTotal">0 FCFA</strong></div>
    <div class="form-group">
      <label>💳 Paiement</label>
      <select id="modePaiement" class="form-control">
        <option value="espece">💵 Espèces</option>
        <option value="om">📱 Orange Money</option>
      </select>
    </div>
    <div class="form-group">
      <label>📍 Adresse de livraison</label>
      <input type="text" id="adresseLiv" class="form-control" placeholder="Votre quartier / adresse">
    </div>
    <div class="form-group">
      <label>📝 Note (optionnel)</label>
      <textarea id="noteCmd" class="form-control" rows="2" placeholder="Instructions..."></textarea>
    </div>
    <button class="btn btn-primary btn-block" onclick="passerCommande()" style="padding:14px">✅ Commander</button>
  </div>
</div>

<?php include 'includes/layout_end.php';?>

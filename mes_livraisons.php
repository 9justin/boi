<?php
require_once 'includes/config.php';
requireRole('chauffeur');
$pdo = getDB();
$filtre = $_GET['statut'] ?? '';
$sql = "SELECT c.*,u.nom,u.prenom,u.telephone,u.adresse FROM commandes c JOIN utilisateurs u ON c.client_id=u.id WHERE c.chauffeur_id=?";
if ($filtre && in_array($filtre,['en_livraison','livree'])) $sql .= " AND c.statut=".$pdo->quote($filtre);
$sql .= " ORDER BY c.date_commande DESC";
$st = $pdo->prepare($sql); $st->execute([getUserId()]);
$livraisons = $st->fetchAll();
$enCours = count(array_filter($livraisons, fn($l) => $l['statut']==='en_livraison'));
$livrees  = count(array_filter($livraisons, fn($l) => $l['statut']==='livree'));
$pageTitle = 'Mes Livraisons — '.SITE_NAME;
$topIcon = '🚗'; $topTitle = 'Mes Livraisons'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?>
<h2 style="font-size:18px;margin-bottom:14px">🚗 Mes Livraisons</h2>
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:14px">
  <div class="stat-card purple"><div class="stat-icon purple">🚗</div><div><div class="stat-value"><?= count($livraisons) ?></div><div class="stat-label">Total</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">📦</div><div><div class="stat-value"><?= $enCours ?></div><div class="stat-label">En cours</div></div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div><div class="stat-value"><?= $livrees ?></div><div class="stat-label">Livrées</div></div></div>
</div>
<div class="filters-bar">
  <a href="mes_livraisons.php" class="filter-btn <?= !$filtre?'active':'' ?>">Toutes</a>
  <a href="mes_livraisons.php?statut=en_livraison" class="filter-btn <?= $filtre==='en_livraison'?'active':'' ?>">🚗 En cours <?= $enCours>0?"($enCours)":'' ?></a>
  <a href="mes_livraisons.php?statut=livree" class="filter-btn <?= $filtre==='livree'?'active':'' ?>">✅ Livrées</a>
</div>
<?php if (empty($livraisons)): ?>
  <div class="empty-state"><span class="empty-icon">🚗</span><h4>Aucune livraison</h4><p>Aucune livraison assignée.</p></div>
<?php else: ?>
  <?php foreach ($livraisons as $l): ?>
  <div class="delivery-card">
    <div class="delivery-card-top">
      <div><strong style="font-size:15px">Commande #<?= $l['id'] ?></strong><div style="font-size:11px;color:var(--text-muted)"><?= formatDate($l['date_commande']) ?></div></div>
      <span class="badge <?= statusClass($l['statut']) ?>"><?= statusLabel($l['statut']) ?></span>
    </div>
    <div class="delivery-meta">
      <div class="order-meta-item"><span class="meta-label">👤 Client</span><span class="meta-val"><?= htmlspecialchars($l['prenom'].' '.$l['nom']) ?></span></div>
      <div class="order-meta-item"><span class="meta-label">💰 Montant</span><span class="meta-val" style="color:var(--primary)"><?= formatMontant($l['montant_total']) ?></span></div>
      <div class="order-meta-item"><span class="meta-label">📍 Adresse</span><span class="meta-val"><?= htmlspecialchars($l['adresse_livraison']??$l['adresse']??'—') ?></span></div>
      <div class="order-meta-item"><span class="meta-label">💳 Paiement</span><span class="meta-val"><?= $l['mode_paiement']==='om'?'📱 OM':'💵 Esp.' ?></span></div>
    </div>
    <div class="delivery-actions">
      <a href="detail_commande.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-outline">👁️ Détails</a>
      <?php if ($l['statut']==='en_livraison'): ?>
        <a href="confirmer_livraison.php?id=<?= $l['id'] ?>" onclick="return confirm('Confirmer livré ?')" class="btn btn-sm btn-success">✅ Confirmer livré</a>
        <?php if ($l['telephone']): ?><a href="tel:<?= htmlspecialchars($l['telephone']) ?>" class="btn btn-sm btn-info">📞 Appeler</a><?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>
<?php include 'includes/layout_end.php'; ?>

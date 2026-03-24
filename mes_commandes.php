<?php
require_once 'includes/config.php';
requireRole('client');
$pdo=getDB();
$st=$pdo->prepare("SELECT c.*,COUNT(dc.id) nb FROM commandes c LEFT JOIN details_commande dc ON c.id=dc.commande_id WHERE c.client_id=? GROUP BY c.id ORDER BY c.date_commande DESC");
$st->execute([getUserId()]);$commandes=$st->fetchAll();
$pageTitle='Mes Commandes — '.SITE_NAME;
$topIcon = '📦'; $topTitle = 'Mes Commandes'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?=flashMsg()?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
  <h2 style="font-size:18px">📦 Mes Commandes</h2>
  <a href="catalogue.php" class="btn btn-primary btn-sm">➕ Commander</a>
</div>
<?php if(empty($commandes)):?>
  <div class="empty-state"><span class="empty-icon">📦</span><h4>Aucune commande</h4><p>Parcourez le catalogue !</p><a href="catalogue.php" class="btn btn-primary" style="margin-top:14px">🍾 Catalogue</a></div>
<?php else:?>
  <?php foreach($commandes as $c):?>
  <div class="order-card <?=statusCardClass($c['statut'])?>">
    <div class="order-card-top">
      <span class="order-card-id">#<?=$c['id']?></span>
      <span class="badge <?=statusClass($c['statut'])?>"><?=statusLabel($c['statut'])?></span>
    </div>
    <div class="order-card-meta">
      <div class="order-meta-item"><span class="meta-label">📅 Date</span><span class="meta-val"><?=date('d/m/Y',strtotime($c['date_commande']))?></span></div>
      <div class="order-meta-item"><span class="meta-label">💰 Total</span><span class="meta-val" style="color:var(--primary)"><?=formatMontant($c['montant_total'])?></span></div>
      <div class="order-meta-item"><span class="meta-label">💳 Paiement</span><span class="meta-val"><?=$c['mode_paiement']==='om'?'📱 OM':'💵 Esp.'?></span></div>
      <div class="order-meta-item"><span class="meta-label">📦 Articles</span><span class="meta-val"><?=$c['nb']?> art.</span></div>
    </div>
    <div class="order-card-actions">
      <a href="detail_commande.php?id=<?=$c['id']?>" class="btn btn-sm btn-outline">👁️ Détails</a>
      <?php if($c['note_gerant']):?>
        <button class="btn btn-sm btn-gold" onclick="showNote('<?=htmlspecialchars(addslashes($c['note_gerant']))?>')">📝 Note</button>
      <?php endif;?>
    </div>
  </div>
  <?php endforeach;?>
<?php endif;?>
</div>

<div class="modal-overlay hidden" id="noteModal">
  <div class="modal">
    <div class="modal-handle"></div>
    <div class="modal-header"><h3>📝 Note du gérant</h3><button class="modal-close" onclick="closeModal('noteModal')">✕</button></div>
    <div class="modal-body"><div id="noteContent" style="background:var(--cream);padding:14px;border-radius:12px;line-height:1.6;font-size:14px"></div></div>
    <div class="modal-footer"><button class="btn btn-primary" onclick="closeModal('noteModal')">Fermer</button></div>
  </div>
</div>
<?php include 'includes/layout_end.php';?>
<script>function showNote(n){document.getElementById('noteContent').textContent=n;openModal('noteModal');}</script>

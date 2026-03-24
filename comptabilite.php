<?php
require_once 'includes/config.php';
requireRoles(['comptable','gerant']);
$pdo = getDB();
$totalRev=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme'")->fetchColumn();
$totalOM=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme' AND mode_paiement='om'")->fetchColumn();
$totalEsp=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme' AND mode_paiement='espece'")->fetchColumn();
$cmdStats=[];foreach($pdo->query("SELECT statut,COUNT(*) c FROM commandes GROUP BY statut")->fetchAll() as $r)$cmdStats[$r['statut']]=$r['c'];
$mensuel=$pdo->query("SELECT DATE_FORMAT(date_transaction,'%b %Y') mois,SUM(montant) total FROM transactions WHERE statut='confirme' GROUP BY DATE_FORMAT(date_transaction,'%Y-%m') ORDER BY date_transaction DESC LIMIT 12")->fetchAll();
$pageTitle='Comptabilité — '.SITE_NAME; $topIcon = '💰'; $topTitle = 'Comptabilité'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
  <h2 style="font-size:18px">💰 Comptabilité</h2>
  <a href="transactions.php" class="btn btn-primary btn-sm">📋 Transactions</a>
</div>
<div class="stats-grid">
  <div class="stat-card green"><div class="stat-icon green">💰</div><div><div class="stat-value" style="font-size:13px"><?=formatMontant($totalRev)?></div><div class="stat-label">Total encaissé</div></div></div>
  <div class="stat-card gold"><div class="stat-icon gold">📱</div><div><div class="stat-value" style="font-size:13px"><?=formatMontant($totalOM)?></div><div class="stat-label">Orange Money</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">💵</div><div><div class="stat-value" style="font-size:13px"><?=formatMontant($totalEsp)?></div><div class="stat-label">Espèces</div></div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div><div class="stat-value"><?=$cmdStats['approuvee']??0?></div><div class="stat-label">Approuvées</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">🚗</div><div><div class="stat-value"><?=$cmdStats['livree']??0?></div><div class="stat-label">Livrées</div></div></div>
  <div class="stat-card red"><div class="stat-icon red">❌</div><div><div class="stat-value"><?=$cmdStats['refusee']??0?></div><div class="stat-label">Refusées</div></div></div>
</div>
<?php if(!empty($mensuel)): $max=max(array_column($mensuel,'total'));?>
<div class="card">
  <div class="card-header"><h3>📅 Revenus mensuels</h3></div>
  <div class="card-body">
    <?php foreach($mensuel as $m):?>
    <div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px"><span><?=$m['mois']?></span><strong><?=formatMontant($m['total'])?></strong></div>
      <div class="progress-bar"><div class="progress-fill" style="width:<?=$max>0?round($m['total']/$max*100):0?>%"></div></div>
    </div>
    <?php endforeach;?>
  </div>
</div>
<?php endif;?>
</div>
<?php include 'includes/layout_end.php'; ?>

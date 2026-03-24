<?php
require_once 'includes/config.php';
requireRole('gerant');
$pdo=getDB();
$totalRev=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme'")->fetchColumn();
$totalOM=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme' AND mode_paiement='om'")->fetchColumn();
$totalEsp=$pdo->query("SELECT COALESCE(SUM(montant),0) FROM transactions WHERE statut='confirme' AND mode_paiement='espece'")->fetchColumn();
$cmdStats=[];foreach($pdo->query("SELECT statut,COUNT(*) c FROM commandes GROUP BY statut")->fetchAll() as $r)$cmdStats[$r['statut']]=$r['c'];
$nbClients=$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='client'")->fetchColumn();
$nbChauf=$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='chauffeur' AND actif=1")->fetchColumn();
$recentes=$pdo->query("SELECT c.*,u.nom,u.prenom FROM commandes c JOIN utilisateurs u ON c.client_id=u.id ORDER BY c.date_commande DESC LIMIT 5")->fetchAll();
$mensuel=$pdo->query("SELECT DATE_FORMAT(date_transaction,'%b %Y') mois,SUM(montant) total FROM transactions WHERE statut='confirme' GROUP BY DATE_FORMAT(date_transaction,'%Y-%m') ORDER BY date_transaction DESC LIMIT 6")->fetchAll();
$pageTitle='Tableau de bord — '.SITE_NAME;
$topIcon = '📊'; $topTitle = 'Tableau de bord'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?=flashMsg()?>
<h2 style="font-size:18px;margin-bottom:14px">📊 Tableau de bord</h2>
<div class="stats-grid">
  <div class="stat-card green"><div class="stat-icon green">💰</div><div><div class="stat-value" style="font-size:14px"><?=formatMontant($totalRev)?></div><div class="stat-label">Revenus totaux</div></div></div>
  <div class="stat-card gold"><div class="stat-icon gold">📱</div><div><div class="stat-value" style="font-size:14px"><?=formatMontant($totalOM)?></div><div class="stat-label">Orange Money</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">💵</div><div><div class="stat-value" style="font-size:14px"><?=formatMontant($totalEsp)?></div><div class="stat-label">Espèces</div></div></div>
  <div class="stat-card orange"><div class="stat-icon orange">⏳</div><div><div class="stat-value"><?=$cmdStats['en_attente']??0?></div><div class="stat-label">En attente</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">🚗</div><div><div class="stat-value"><?=$cmdStats['en_livraison']??0?></div><div class="stat-label">En livraison</div></div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div><div class="stat-value"><?=$cmdStats['livree']??0?></div><div class="stat-label">Livrées</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">👥</div><div><div class="stat-value"><?=$nbClients?></div><div class="stat-label">Clients</div></div></div>
  <div class="stat-card purple"><div class="stat-icon purple">🚗</div><div><div class="stat-value"><?=$nbChauf?></div><div class="stat-label">Chauffeurs</div></div></div>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Dernières commandes</h3><a href="commandes.php" class="btn btn-sm btn-primary">Tout voir</a></div>
  <?php foreach($recentes as $c):?>
  <div style="padding:11px 16px;border-bottom:1px solid var(--cream-dark);display:flex;align-items:center;gap:10px">
    <div style="flex:1">
      <div style="font-weight:600;font-size:13px"><?=htmlspecialchars($c['prenom'].' '.$c['nom'])?> <span style="font-weight:400;color:var(--text-muted)">#<?=$c['id']?></span></div>
      <div style="font-size:12px;color:var(--text-muted)"><?=formatMontant($c['montant_total'])?></div>
    </div>
    <span class="badge <?=statusClass($c['statut'])?>"><?=statusLabel($c['statut'])?></span>
    <a href="detail_commande.php?id=<?=$c['id']?>" style="color:var(--primary);font-size:18px">→</a>
  </div>
  <?php endforeach;?>
</div>

<?php if(!empty($mensuel)): $max=max(array_column($mensuel,'total'));?>
<div class="card">
  <div class="card-header"><h3>📅 Revenus mensuels</h3></div>
  <div class="card-body">
    <?php foreach($mensuel as $m):?>
    <div style="margin-bottom:12px">
      <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span><?=$m['mois']?></span><strong><?=formatMontant($m['total'])?></strong></div>
      <div class="progress-bar"><div class="progress-fill" style="width:<?=$max>0?round($m['total']/$max*100):0?>%"></div></div>
    </div>
    <?php endforeach;?>
  </div>
</div>
<?php endif;?>
</div>
<?php include 'includes/layout_end.php';?>

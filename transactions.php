<?php
require_once 'includes/config.php';
requireRoles(['comptable','gerant']);
$pdo = getDB();
$transactions=$pdo->query("SELECT t.*,u.nom,u.prenom FROM transactions t JOIN commandes c ON t.commande_id=c.id JOIN utilisateurs u ON c.client_id=u.id ORDER BY t.date_transaction DESC")->fetchAll();
$total=array_sum(array_column($transactions,'montant'));
$pageTitle='Transactions — '.SITE_NAME; $topIcon = '💳'; $topTitle = 'Transactions'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
  <h2 style="font-size:18px">💳 Transactions</h2>
  <span style="font-weight:700;color:var(--primary);font-size:13px"><?=formatMontant($total)?></span>
</div>
<?php if(empty($transactions)):?><div class="empty-state"><span class="empty-icon">💳</span><h4>Aucune transaction</h4></div>
<?php else: foreach($transactions as $t):?>
<div style="background:var(--white);border-radius:14px;padding:13px 15px;box-shadow:var(--shadow);margin-bottom:9px;border-left:3px solid var(--success)">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
    <strong style="font-size:14px"><?=htmlspecialchars($t['prenom'].' '.$t['nom'])?></strong>
    <strong style="color:var(--primary)"><?=formatMontant($t['montant'])?></strong>
  </div>
  <div style="display:flex;align-items:center;justify-content:space-between">
    <div style="font-size:12px;color:var(--text-muted)"><?=$t['mode_paiement']==='om'?'📱 Orange Money':'💵 Espèces'?> — Cmd <a href="detail_commande.php?id=<?=$t['commande_id']?>" style="color:var(--primary)">#<?=$t['commande_id']?></a></div>
    <span style="font-size:11px;color:var(--text-muted)"><?=date('d/m/Y',strtotime($t['date_transaction']))?></span>
  </div>
</div>
<?php endforeach; endif;?>
<div style="background:var(--primary);border-radius:14px;padding:14px 16px;text-align:center;margin-top:4px">
  <div style="color:rgba(255,255,255,.7);font-size:12px;margin-bottom:4px">TOTAL GÉNÉRAL</div>
  <div style="color:#fff;font-family:'Playfair Display',serif;font-size:22px;font-weight:700"><?=formatMontant($total)?></div>
</div>
</div>
<?php include 'includes/layout_end.php'; ?>

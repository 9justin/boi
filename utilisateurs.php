<?php
require_once 'includes/config.php';
requireRole('gerant');
$pdo = getDB();
$users = $pdo->query("SELECT id,nom,prenom,email,role,telephone,date_inscription,actif FROM utilisateurs ORDER BY role,nom")->fetchAll();
$count = []; foreach($users as $u) $count[$u['role']] = ($count[$u['role']]??0)+1;
$pageTitle = 'Utilisateurs — '.SITE_NAME; $topIcon = '👥'; $topTitle = 'Utilisateurs'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?>
<h2 style="font-size:18px;margin-bottom:14px">👥 Utilisateurs</h2>
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:14px">
  <div class="stat-card green"><div class="stat-icon green" style="width:32px;height:32px;font-size:14px">👥</div><div><div class="stat-value"><?=$count['client']??0?></div><div class="stat-label">Clients</div></div></div>
  <div class="stat-card gold"><div class="stat-icon gold" style="width:32px;height:32px;font-size:14px">👔</div><div><div class="stat-value"><?=$count['gerant']??0?></div><div class="stat-label">Gérants</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue" style="width:32px;height:32px;font-size:14px">📊</div><div><div class="stat-value"><?=$count['comptable']??0?></div><div class="stat-label">Compt.</div></div></div>
  <div class="stat-card purple"><div class="stat-icon purple" style="width:32px;height:32px;font-size:14px">🚗</div><div><div class="stat-value"><?=$count['chauffeur']??0?></div><div class="stat-label">Chauf.</div></div></div>
</div>
<?php foreach($users as $u):?>
<div style="background:var(--white);border-radius:14px;padding:13px 15px;box-shadow:var(--shadow);margin-bottom:9px;display:flex;align-items:center;gap:12px">
  <div class="mini-avatar role-<?=$u['role']?>"><?=strtoupper(mb_substr($u['prenom'],0,1).mb_substr($u['nom'],0,1))?></div>
  <div style="flex:1;min-width:0">
    <div style="font-weight:700;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($u['prenom'].' '.$u['nom'])?></div>
    <div style="font-size:11px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($u['email'])?></div>
    <?php if($u['telephone']):?><div style="font-size:11px;color:var(--primary)"><?=htmlspecialchars($u['telephone'])?></div><?php endif;?>
  </div>
  <div style="text-align:right;flex-shrink:0">
    <span class="role-badge role-<?=$u['role']?>"><?=ucfirst($u['role'])?></span>
    <div style="margin-top:4px"><span class="badge <?=$u['actif']?'badge-success':'badge-danger'?>" style="font-size:10px"><?=$u['actif']?'✅':'❌'?></span></div>
  </div>
</div>
<?php endforeach;?>
</div>
<?php include 'includes/layout_end.php'; ?>

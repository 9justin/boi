<?php
require_once 'includes/config.php';
requireRole('gerant');
$pdo=getDB();$filtre=$_GET['statut']??'';
$sql="SELECT c.*,u.nom,u.prenom,u.telephone,ch.nom ch_nom,ch.prenom ch_prenom FROM commandes c JOIN utilisateurs u ON c.client_id=u.id LEFT JOIN utilisateurs ch ON c.chauffeur_id=ch.id";
if($filtre&&in_array($filtre,['en_attente','approuvee','refusee','en_livraison','livree']))$sql.=" WHERE c.statut=".$pdo->quote($filtre);
$sql.=" ORDER BY c.date_commande DESC";
$commandes=$pdo->query($sql)->fetchAll();
$counts=[];foreach($pdo->query("SELECT statut,COUNT(*) c FROM commandes GROUP BY statut")->fetchAll() as $r)$counts[$r['statut']]=$r['c'];
$chs=$pdo->query("SELECT id,prenom,nom,telephone FROM utilisateurs WHERE role='chauffeur' AND actif=1 ORDER BY nom")->fetchAll();
$pageTitle='Commandes — '.SITE_NAME;
$topIcon = '📋'; $topTitle = 'Commandes'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?=flashMsg()?>
<h2 style="font-size:18px;margin-bottom:12px">📋 Commandes <?=!empty($counts['en_attente'])?'<span class="badge badge-warning">'.$counts['en_attente'].' en attente</span>':''?></h2>
<div class="filters-bar">
  <a href="commandes.php" class="filter-btn <?=!$filtre?'active':''?>">Toutes</a>
  <a href="commandes.php?statut=en_attente" class="filter-btn <?=$filtre==='en_attente'?'active':''?>">⏳ Attente (<?=$counts['en_attente']??0?>)</a>
  <a href="commandes.php?statut=approuvee" class="filter-btn <?=$filtre==='approuvee'?'active':''?>">✅ Ok</a>
  <a href="commandes.php?statut=en_livraison" class="filter-btn <?=$filtre==='en_livraison'?'active':''?>">🚗 Livraison</a>
  <a href="commandes.php?statut=livree" class="filter-btn <?=$filtre==='livree'?'active':''?>">🚚 Livrées</a>
  <a href="commandes.php?statut=refusee" class="filter-btn <?=$filtre==='refusee'?'active':''?>">❌ Refusées</a>
</div>
<?php if(empty($commandes)):?><div class="empty-state"><span class="empty-icon">📋</span><h4>Aucune commande</h4></div><?php else:?>
<?php foreach($commandes as $c):?>
<div class="order-card <?=statusCardClass($c['statut'])?>">
  <div class="order-card-top">
    <span class="order-card-id">#<?=$c['id']?></span>
    <span class="badge <?=statusClass($c['statut'])?>"><?=statusLabel($c['statut'])?></span>
  </div>
  <div class="order-card-meta">
    <div class="order-meta-item"><span class="meta-label">👤 Client</span><span class="meta-val"><?=htmlspecialchars($c['prenom'].' '.$c['nom'])?></span></div>
    <div class="order-meta-item"><span class="meta-label">💰 Total</span><span class="meta-val" style="color:var(--primary)"><?=formatMontant($c['montant_total'])?></span></div>
    <div class="order-meta-item"><span class="meta-label">💳 Paiement</span><span class="meta-val"><?=$c['mode_paiement']==='om'?'📱 OM':'💵 Esp.'?></span></div>
    <div class="order-meta-item"><span class="meta-label">🚗 Chauffeur</span><span class="meta-val"><?=$c['chauffeur_id']?htmlspecialchars($c['ch_prenom'].' '.$c['ch_nom']):'Non assigné'?></span></div>
  </div>
  <div class="order-card-actions">
    <a href="detail_commande.php?id=<?=$c['id']?>" class="btn btn-sm btn-outline">👁️ Voir</a>
    <?php if($c['statut']==='en_attente'):?>
      <a href="traiter_commande.php?id=<?=$c['id']?>&action=approuvee" onclick="return confirm('Approuver ?')" class="btn btn-sm btn-success">✅</a>
      <a href="traiter_commande.php?id=<?=$c['id']?>&action=refusee" onclick="return confirm('Refuser ?')" class="btn btn-sm btn-danger">❌</a>
    <?php elseif($c['statut']==='approuvee'):?>
      <button class="btn btn-sm btn-info" onclick="assignCmd(<?=$c['id']?>)">🚗 Assigner</button>
    <?php endif;?>
  </div>
</div>
<?php endforeach;endif;?>
</div>

<div class="modal-overlay hidden" id="assignModal">
  <div class="modal"><div class="modal-handle"></div>
    <div class="modal-header"><h3>🚗 Assigner chauffeur</h3><button class="modal-close" onclick="closeModal('assignModal')">✕</button></div>
    <form method="POST" action="assigner_chauffeur.php">
      <input type="hidden" name="commande_id" id="assignCmdId">
      <div class="modal-body">
        <div class="form-group"><label>Chauffeur</label>
          <select name="chauffeur_id" class="form-control" required>
            <option value="">— Choisir —</option>
            <?php foreach($chs as $ch):?><option value="<?=$ch['id']?>"><?=htmlspecialchars($ch['prenom'].' '.$ch['nom'])?><?=$ch['telephone']?' ('.$ch['telephone'].')':''?></option><?php endforeach;?>
          </select>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('assignModal')">Annuler</button><button type="submit" class="btn btn-primary">✅ Assigner</button></div>
    </form>
  </div>
</div>
<?php include 'includes/layout_end.php';?>
<script>function assignCmd(id){document.getElementById('assignCmdId').value=id;openModal('assignModal');}</script>

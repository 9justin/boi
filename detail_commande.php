<?php
require_once 'includes/config.php';
requireLogin();
$id=intval($_GET['id']??0);$pdo=getDB();
$st=$pdo->prepare("SELECT c.*,u.nom,u.prenom,u.email,u.telephone,ch.nom ch_nom,ch.prenom ch_prenom,ch.telephone ch_tel FROM commandes c JOIN utilisateurs u ON c.client_id=u.id LEFT JOIN utilisateurs ch ON c.chauffeur_id=ch.id WHERE c.id=?");
$st->execute([$id]);$cmd=$st->fetch();
if(!$cmd){redirect('index.php','Introuvable.','error');}
if(isClient()&&$cmd['client_id']!=getUserId()){redirect('mes_commandes.php','Accès refusé.','error');}
if(isChauffeur()&&$cmd['chauffeur_id']!=getUserId()){redirect('mes_livraisons.php','Accès refusé.','error');}
$det=$pdo->prepare("SELECT dc.*,b.nom bn,b.categorie FROM details_commande dc JOIN boissons b ON dc.boisson_id=b.id WHERE dc.commande_id=?");
$det->execute([$id]);$details=$det->fetchAll();
$back=isClient()?'mes_commandes.php':(isChauffeur()?'mes_livraisons.php':'commandes.php');
$pageTitle="Commande #$id — ".SITE_NAME;
$topIcon = '📦'; $topTitle = 'Détail Commande'; include 'includes/layout.php';
?>
<div class="page-wrap">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
  <a href="<?=$back?>" style="background:var(--cream);border-radius:10px;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">←</a>
  <h2 style="font-size:18px">Commande #<?=$id?></h2>
  <span class="badge <?=statusClass($cmd['statut'])?>" style="margin-left:auto"><?=statusLabel($cmd['statut'])?></span>
</div>
<?=flashMsg()?>

<!-- Infos commande -->
<div class="card">
  <div class="card-header"><h3>ℹ️ Détails</h3></div>
  <div class="card-body">
    <div class="info-row"><span>Date</span><strong><?=formatDate($cmd['date_commande'])?></strong></div>
    <div class="info-row"><span>Paiement</span><strong><?=$cmd['mode_paiement']==='om'?'📱 Orange Money':'💵 Espèces'?></strong></div>
    <div class="info-row"><span>Total</span><strong style="color:var(--primary);font-size:16px"><?=formatMontant($cmd['montant_total'])?></strong></div>
    <?php if($cmd['adresse_livraison']):?><div class="info-row"><span>📍 Adresse</span><strong><?=htmlspecialchars($cmd['adresse_livraison'])?></strong></div><?php endif;?>
    <?php if($cmd['note_client']):?><div class="info-row"><span>Note client</span><span><?=htmlspecialchars($cmd['note_client'])?></span></div><?php endif;?>
  </div>
</div>

<!-- Articles -->
<div class="card">
  <div class="card-header"><h3>📦 Articles</h3></div>
  <div class="card-body" style="padding:0">
    <?php foreach($details as $d):?>
    <div style="padding:13px 16px;border-bottom:1px solid var(--cream-dark);display:flex;align-items:center;gap:10px">
      <span style="font-size:26px"><?=categoryEmoji($d['categorie'])?></span>
      <div style="flex:1">
        <div style="font-weight:600;font-size:14px"><?=htmlspecialchars($d['bn'])?></div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">
          <?php if($d['quantite_casiers']>0):?><?=$d['quantite_casiers']?> casier(s) × <?=formatMontant($d['prix_casier'])?><?php endif;?>
          <?php if($d['quantite_casiers']>0&&$d['quantite_demi_casiers']>0):?><br><?php endif;?>
          <?php if($d['quantite_demi_casiers']>0):?><?=$d['quantite_demi_casiers']?> demi-cas. × <?=formatMontant($d['prix_demi_casier'])?><?php endif;?>
        </div>
      </div>
      <strong style="color:var(--primary)"><?=formatMontant($d['sous_total'])?></strong>
    </div>
    <?php endforeach;?>
    <div style="padding:13px 16px;display:flex;justify-content:space-between;background:var(--cream)">
      <strong>TOTAL</strong>
      <strong style="color:var(--primary);font-size:16px"><?=formatMontant($cmd['montant_total'])?></strong>
    </div>
  </div>
</div>

<!-- Client (si gérant/chauffeur) -->
<?php if(!isClient()):?>
<div class="card">
  <div class="card-header"><h3>👤 Client</h3></div>
  <div class="card-body">
    <div class="info-row"><span>Nom</span><strong><?=htmlspecialchars($cmd['prenom'].' '.$cmd['nom'])?></strong></div>
    <div class="info-row"><span>Email</span><span style="font-size:12px"><?=htmlspecialchars($cmd['email'])?></span></div>
    <?php if($cmd['telephone']):?><div class="info-row"><span>Tél.</span><a href="tel:<?=htmlspecialchars($cmd['telephone'])?>" style="color:var(--primary);font-weight:600"><?=htmlspecialchars($cmd['telephone'])?></a></div><?php endif;?>
  </div>
</div>
<?php endif;?>

<!-- Chauffeur -->
<?php if($cmd['chauffeur_id']):?>
<div class="card" style="border-left:4px solid var(--purple)">
  <div class="card-header"><h3>🚗 Chauffeur</h3></div>
  <div class="card-body">
    <div class="info-row"><span>Nom</span><strong><?=htmlspecialchars($cmd['ch_prenom'].' '.$cmd['ch_nom'])?></strong></div>
    <?php if($cmd['ch_tel']):?><div class="info-row"><span>Tél.</span><a href="tel:<?=htmlspecialchars($cmd['ch_tel'])?>" style="color:var(--primary);font-weight:600"><?=htmlspecialchars($cmd['ch_tel'])?></a></div><?php endif;?>
  </div>
</div>
<?php endif;?>

<?php if($cmd['note_gerant']):?>
<div class="card" style="border-left:4px solid var(--gold)">
  <div class="card-header"><h3>📋 Note du gérant</h3></div>
  <div class="card-body"><p style="font-size:14px;line-height:1.6;color:var(--text-light)"><?=nl2br(htmlspecialchars($cmd['note_gerant']))?></p></div>
</div>
<?php endif;?>

<!-- Actions gérant -->
<?php if(isGerant()&&$cmd['statut']==='en_attente'):?>
<div style="display:flex;gap:10px;margin-top:4px">
  <a href="traiter_commande.php?id=<?=$id?>&action=approuvee" onclick="return confirm('Approuver ?')" class="btn btn-success" style="flex:1;padding:14px;justify-content:center">✅ Approuver</a>
  <a href="traiter_commande.php?id=<?=$id?>&action=refusee"  onclick="return confirm('Refuser ?')"   class="btn btn-danger"  style="flex:1;padding:14px;justify-content:center">❌ Refuser</a>
</div>
<?php elseif(isGerant()&&$cmd['statut']==='approuvee'):?>
<button class="btn btn-info btn-block" style="padding:14px" onclick="openModal('assignModal')">🚗 Assigner un chauffeur</button>
<?php elseif(isChauffeur()&&$cmd['statut']==='en_livraison'):?>
<a href="confirmer_livraison.php?id=<?=$id?>" onclick="return confirm('Confirmer la livraison ?')" class="btn btn-success btn-block" style="padding:14px">✅ Confirmer livré</a>
<?php endif;?>
</div>

<?php if(isGerant()):?>
<div class="modal-overlay hidden" id="assignModal">
  <div class="modal">
    <div class="modal-handle"></div>
    <div class="modal-header"><h3>🚗 Assigner chauffeur</h3><button class="modal-close" onclick="closeModal('assignModal')">✕</button></div>
    <form method="POST" action="assigner_chauffeur.php">
      <input type="hidden" name="commande_id" value="<?=$id?>">
      <div class="modal-body">
        <div class="form-group">
          <label>Choisir un chauffeur</label>
          <select name="chauffeur_id" class="form-control" required>
            <option value="">— Sélectionner —</option>
            <?php $chs=$pdo->query("SELECT id,prenom,nom,telephone FROM utilisateurs WHERE role='chauffeur' AND actif=1 ORDER BY nom")->fetchAll();foreach($chs as $ch):?>
              <option value="<?=$ch['id']?>"><?=htmlspecialchars($ch['prenom'].' '.$ch['nom'])?><?=$ch['telephone']?' ('.$ch['telephone'].')':''?></option>
            <?php endforeach;?>
          </select>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('assignModal')">Annuler</button><button type="submit" class="btn btn-primary">✅ Assigner</button></div>
    </form>
  </div>
</div>
<?php endif;?>
<?php include 'includes/layout_end.php';?>

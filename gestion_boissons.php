<?php
require_once 'includes/config.php';
requireRole('gerant');
$pdo = getDB(); $error = '';
if (isset($_GET['del'])) { $pdo->prepare("UPDATE boissons SET actif=0 WHERE id=?")->execute([intval($_GET['del'])]); redirect('gestion_boissons.php','Boisson supprimée.'); }
if (isset($_GET['toggle'])) { $tid=intval($_GET['toggle']); $cur=$pdo->prepare("SELECT actif FROM boissons WHERE id=?"); $cur->execute([$tid]); $row=$cur->fetch(); if($row)$pdo->prepare("UPDATE boissons SET actif=? WHERE id=?")->execute([$row['actif']?0:1,$tid]); redirect('gestion_boissons.php','Statut mis à jour.'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $nom=trim($_POST['nom']??''); $desc=trim($_POST['description']??''); $prixC=floatval($_POST['prix_casier']??0);
    $unites=intval($_POST['unite_par_casier']??24); $cat=trim($_POST['categorie']??''); $stockC=intval($_POST['stock_casiers']??0);
    $actif=intval($_POST['actif']??1); $bid=intval($_POST['id']??0);
    $prixD=round($prixC/2,2); $stockD=(int)floor($stockC/2);
    if(!$nom||$prixC<=0){$error='Nom et prix casier obligatoires.';}
    elseif($bid){ $pdo->prepare("UPDATE boissons SET nom=?,description=?,prix_casier=?,prix_demi_casier=?,unite_par_casier=?,categorie=?,stock_casiers=?,stock_demi_casiers=?,actif=? WHERE id=?")->execute([$nom,$desc,$prixC,$prixD,$unites,$cat,$stockC,$stockD,$actif,$bid]); redirect('gestion_boissons.php',"$nom mis à jour ✅"); }
    else { $pdo->prepare("INSERT INTO boissons(nom,description,prix_casier,prix_demi_casier,unite_par_casier,categorie,stock_casiers,stock_demi_casiers)VALUES(?,?,?,?,?,?,?,?)")->execute([$nom,$desc,$prixC,$prixD,$unites,$cat,$stockC,$stockD]); redirect('gestion_boissons.php',"$nom ajoutée ✅"); }
}
$boissons=$pdo->query("SELECT * FROM boissons ORDER BY categorie,nom")->fetchAll();
$pageTitle='Boissons — '.SITE_NAME; $topIcon = '🍾'; $topTitle = 'Boissons'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?><?php if($error):?><div class="alert alert-error">❌ <?=htmlspecialchars($error)?></div><?php endif;?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
  <h2 style="font-size:18px">🍾 Boissons</h2>
  <button class="btn btn-primary btn-sm" onclick="openModal('addModal')">➕ Ajouter</button>
</div>
<?php foreach($boissons as $b):?>
<div class="card" style="margin-bottom:10px;border-left:3px solid <?=$b['actif']?'var(--primary)':'var(--cream-dark)'?>">
  <div style="padding:13px 15px">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
      <span style="font-size:28px"><?=categoryEmoji($b['categorie'])?></span>
      <div style="flex:1"><div style="font-weight:700;font-size:14px"><?=htmlspecialchars($b['nom'])?></div><div style="font-size:11px;color:var(--text-muted)"><?=htmlspecialchars($b['categorie'])?></div></div>
      <label class="toggle-switch"><input type="checkbox" <?=$b['actif']?'checked':''?> onchange="window.location='gestion_boissons.php?toggle=<?=$b['id']?>'"><span class="toggle-slider"></span></label>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-bottom:10px">
      <div style="background:rgba(26,92,56,.07);border-radius:9px;padding:8px;text-align:center"><div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Casier</div><div style="font-weight:700;color:var(--primary);font-size:13px"><?=formatMontant($b['prix_casier'])?></div><div style="font-size:10px;color:var(--text-muted)">Stock: <?=$b['stock_casiers']?></div></div>
      <div style="background:rgba(201,168,76,.08);border-radius:9px;padding:8px;text-align:center"><div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Demi-casier</div><div style="font-weight:700;color:var(--gold);font-size:13px"><?=formatMontant($b['prix_demi_casier'])?></div><div style="font-size:10px;color:var(--text-muted)">Stock: <?=$b['stock_demi_casiers']?></div></div>
    </div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-sm btn-outline" style="flex:1" onclick='fillEdit(<?=json_encode($b)?>)'>✏️ Modifier</button>
      <a href="gestion_boissons.php?del=<?=$b['id']?>" onclick="return confirm('Supprimer ?')" class="btn btn-sm btn-danger">🗑️</a>
    </div>
  </div>
</div>
<?php endforeach;?>
</div>

<!-- Modal Ajouter -->
<div class="modal-overlay hidden" id="addModal"><div class="modal"><div class="modal-handle"></div>
  <div class="modal-header"><h3>➕ Ajouter une boisson</h3><button class="modal-close" onclick="closeModal('addModal')">✕</button></div>
  <form method="POST"><div class="modal-body">
    <div class="form-row"><div class="form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" required placeholder="Coca-Cola"></div><div class="form-group"><label>Catégorie</label><input type="text" name="categorie" class="form-control" placeholder="Sodas" list="cats"><datalist id="cats"><option value="Sodas"><option value="Eaux"><option value="Bières"><option value="Maltes"><option value="Jus"><option value="Thés"><option value="Énergisants"></datalist></div></div>
    <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2" placeholder="Description courte"></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>💰 Prix Casier (FCFA) *</label><input type="number" name="prix_casier" id="aPrixC" class="form-control" required min="1" oninput="updA(this.value)"></div>
      <div class="form-group"><label>💰 Demi-casier (auto)</label><input type="text" id="aPrixD" class="form-control" readonly style="background:#f5f5f5;color:var(--gold);font-weight:700" placeholder="÷ 2"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Unités/casier</label><input type="number" name="unite_par_casier" class="form-control" value="24" min="1"></div>
      <div class="form-group"><label>📦 Stock casiers</label><input type="number" name="stock_casiers" id="aStockC" class="form-control" value="0" min="0" oninput="updAS(this.value)"></div>
    </div>
    <div class="form-group"><label>📦 Stock demi-casiers (auto)</label><input type="text" id="aStockD" class="form-control" readonly style="background:#f5f5f5;color:var(--gold);font-weight:700" value="0"></div>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Annuler</button><button type="submit" class="btn btn-primary">💾 Enregistrer</button></div></form>
</div></div>

<!-- Modal Modifier -->
<div class="modal-overlay hidden" id="editModal"><div class="modal"><div class="modal-handle"></div>
  <div class="modal-header"><h3>✏️ Modifier</h3><button class="modal-close" onclick="closeModal('editModal')">✕</button></div>
  <form method="POST"><input type="hidden" name="id" id="eId"><div class="modal-body">
    <div class="form-row"><div class="form-group"><label>Nom *</label><input type="text" name="nom" id="eNom" class="form-control" required></div><div class="form-group"><label>Catégorie</label><input type="text" name="categorie" id="eCat" class="form-control" list="cats"></div></div>
    <div class="form-group"><label>Description</label><textarea name="description" id="eDesc" class="form-control" rows="2"></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>💰 Prix Casier *</label><input type="number" name="prix_casier" id="ePrixC" class="form-control" required min="1" oninput="updE(this.value)"></div>
      <div class="form-group"><label>💰 Demi-casier (auto)</label><input type="text" id="ePrixD" class="form-control" readonly style="background:#f5f5f5;color:var(--gold);font-weight:700"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Unités/casier</label><input type="number" name="unite_par_casier" id="eUnites" class="form-control"></div>
      <div class="form-group"><label>📦 Stock casiers</label><input type="number" name="stock_casiers" id="eStockC" class="form-control" min="0" oninput="updES(this.value)"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>📦 Stock demi-casiers (auto)</label><input type="text" id="eStockD" class="form-control" readonly style="background:#f5f5f5;color:var(--gold);font-weight:700"></div>
      <div class="form-group"><label>Statut</label><select name="actif" id="eActif" class="form-control"><option value="1">✅ Actif</option><option value="0">❌ Inactif</option></select></div>
    </div>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('editModal')">Annuler</button><button type="submit" class="btn btn-primary">💾 Mettre à jour</button></div></form>
</div></div>

<?php include 'includes/layout_end.php'; ?>
<script>
const fmt=v=>Math.round(v).toLocaleString('fr-FR')+' FCFA';
function updA(v){const p=parseFloat(v)||0;document.getElementById('aPrixD').value=p>0?fmt(p/2):'';}
function updAS(v){document.getElementById('aStockD').value=Math.floor((parseInt(v)||0)/2);}
function updE(v){const p=parseFloat(v)||0;document.getElementById('ePrixD').value=p>0?fmt(p/2):'';}
function updES(v){document.getElementById('eStockD').value=Math.floor((parseInt(v)||0)/2);}
function fillEdit(b){
  document.getElementById('eId').value=b.id;document.getElementById('eNom').value=b.nom;
  document.getElementById('eCat').value=b.categorie;document.getElementById('eDesc').value=b.description;
  document.getElementById('ePrixC').value=b.prix_casier;document.getElementById('ePrixD').value=fmt(b.prix_demi_casier);
  document.getElementById('eUnites').value=b.unite_par_casier;document.getElementById('eStockC').value=b.stock_casiers;
  document.getElementById('eStockD').value=b.stock_demi_casiers;document.getElementById('eActif').value=b.actif;
  openModal('editModal');
}
</script>

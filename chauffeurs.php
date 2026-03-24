<?php
require_once 'includes/config.php';
requireRole('gerant');
$pdo = getDB();
$error = '';

if (isset($_GET['del'])) {
    $pdo->prepare("UPDATE utilisateurs SET actif=0 WHERE id=? AND role='chauffeur'")->execute([intval($_GET['del'])]);
    redirect('chauffeurs.php', 'Chauffeur supprimé.');
}
if (isset($_GET['toggle'])) {
    $tid = intval($_GET['toggle']);
    $cur = $pdo->prepare("SELECT actif FROM utilisateurs WHERE id=?"); $cur->execute([$tid]); $row = $cur->fetch();
    if ($row) $pdo->prepare("UPDATE utilisateurs SET actif=? WHERE id=?")->execute([$row['actif'] ? 0 : 1, $tid]);
    redirect('chauffeurs.php', 'Statut mis à jour.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? ''); $nom = trim($_POST['nom'] ?? '');
    $email  = trim($_POST['email']  ?? ''); $pass = $_POST['password'] ?? '';
    $tel    = trim($_POST['telephone'] ?? ''); $adr = trim($_POST['adresse'] ?? '');
    $bid    = intval($_POST['id'] ?? 0);
    if (!$prenom || !$nom || !$email) { $error = 'Prénom, nom et email sont obligatoires.'; }
    elseif ($bid) {
        $sql = "UPDATE utilisateurs SET nom=?,prenom=?,email=?,telephone=?,adresse=?";
        $params = [$nom,$prenom,$email,$tel,$adr];
        if ($pass) { $sql .= ",mot_de_passe=?"; $params[] = hash('sha256', $pass); }
        $sql .= " WHERE id=? AND role='chauffeur'"; $params[] = $bid;
        $pdo->prepare($sql)->execute($params);
        redirect('chauffeurs.php', "Chauffeur mis à jour ✅");
    } else {
        if (!$pass) { $error = 'Mot de passe obligatoire.'; }
        else {
            $st = $pdo->prepare("SELECT id FROM utilisateurs WHERE email=?"); $st->execute([$email]);
            if ($st->fetch()) { $error = 'Email déjà utilisé.'; }
            else {
                $pdo->prepare("INSERT INTO utilisateurs(nom,prenom,email,mot_de_passe,role,telephone,adresse)VALUES(?,?,?,?,'chauffeur',?,?)")
                    ->execute([$nom,$prenom,$email,hash('sha256',$pass),$tel,$adr]);
                redirect('chauffeurs.php', "Chauffeur $prenom $nom ajouté 🚗");
            }
        }
    }
}
$chauffeurs = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM commandes WHERE chauffeur_id=u.id) nb_total, (SELECT COUNT(*) FROM commandes WHERE chauffeur_id=u.id AND statut='livree') nb_livrees FROM utilisateurs u WHERE u.role='chauffeur' ORDER BY u.nom")->fetchAll();
$pageTitle = 'Chauffeurs — ' . SITE_NAME;
$topIcon = '🚗'; $topTitle = 'Chauffeurs'; include 'includes/layout.php';
?>
<div class="page-wrap">
<?= flashMsg() ?>
<?php if ($error): ?><div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
  <h2 style="font-size:18px">🚗 Chauffeurs</h2>
  <button class="btn btn-primary btn-sm" onclick="openModal('addModal')">➕ Ajouter</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:14px">
  <div class="stat-card purple"><div class="stat-icon purple">🚗</div><div><div class="stat-value"><?= count($chauffeurs) ?></div><div class="stat-label">Total</div></div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div><div class="stat-value"><?= count(array_filter($chauffeurs, fn($c) => $c['actif'])) ?></div><div class="stat-label">Actifs</div></div></div>
  <div class="stat-card blue"><div class="stat-icon blue">📦</div><div><div class="stat-value"><?= array_sum(array_column($chauffeurs,'nb_livrees')) ?></div><div class="stat-label">Livrées</div></div></div>
</div>

<?php if (empty($chauffeurs)): ?>
  <div class="empty-state"><span class="empty-icon">🚗</span><h4>Aucun chauffeur</h4><p>Ajoutez votre premier chauffeur.</p></div>
<?php else: ?>
  <?php foreach ($chauffeurs as $ch): ?>
  <div class="card" style="margin-bottom:12px;border-left:3px solid <?= $ch['actif'] ? 'var(--purple)' : 'var(--cream-dark)' ?>">
    <div style="padding:14px 16px">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
        <div class="mini-avatar role-chauffeur"><?= strtoupper(mb_substr($ch['prenom'],0,1).mb_substr($ch['nom'],0,1)) ?></div>
        <div style="flex:1">
          <div style="font-weight:700;font-size:15px"><?= htmlspecialchars($ch['prenom'].' '.$ch['nom']) ?></div>
          <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($ch['email']) ?></div>
          <?php if ($ch['telephone']): ?><a href="tel:<?= htmlspecialchars($ch['telephone']) ?>" style="font-size:12px;color:var(--primary)"><?= htmlspecialchars($ch['telephone']) ?></a><?php endif; ?>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" <?= $ch['actif'] ? 'checked' : '' ?> onchange="window.location='chauffeurs.php?toggle=<?= $ch['id'] ?>'">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
        <div style="background:var(--cream);border-radius:9px;padding:8px 10px;text-align:center">
          <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;font-weight:600">Livraisons</div>
          <div style="font-size:16px;font-weight:700;color:var(--primary)"><?= $ch['nb_total'] ?></div>
        </div>
        <div style="background:var(--cream);border-radius:9px;padding:8px 10px;text-align:center">
          <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;font-weight:600">Livrées</div>
          <div style="font-size:16px;font-weight:700;color:var(--success)"><?= $ch['nb_livrees'] ?></div>
        </div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-sm btn-outline" style="flex:1" onclick='fillEdit(<?= json_encode($ch) ?>)'>✏️ Modifier</button>
        <a href="chauffeurs.php?del=<?= $ch['id'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-sm btn-danger">🗑️</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>

<!-- Modal Ajouter -->
<div class="modal-overlay hidden" id="addModal">
  <div class="modal"><div class="modal-handle"></div>
    <div class="modal-header"><h3>➕ Nouveau chauffeur</h3><button class="modal-close" onclick="closeModal('addModal')">✕</button></div>
    <form method="POST">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" class="form-control" required placeholder="Jean"></div>
          <div class="form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" required placeholder="Dupont"></div>
        </div>
        <div class="form-group"><label>📧 Email *</label><input type="email" name="email" class="form-control" required placeholder="chauffeur@email.com"></div>
        <div class="form-row">
          <div class="form-group"><label>🔒 Mot de passe *</label><input type="password" name="password" class="form-control" required placeholder="Min. 6 car."></div>
          <div class="form-group"><label>📞 Téléphone</label><input type="tel" name="telephone" class="form-control" placeholder="+235..."></div>
        </div>
        <div class="form-group"><label>📍 Adresse</label><input type="text" name="adresse" class="form-control" placeholder="Quartier"></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Annuler</button><button type="submit" class="btn btn-primary">💾 Enregistrer</button></div>
    </form>
  </div>
</div>

<!-- Modal Modifier -->
<div class="modal-overlay hidden" id="editModal">
  <div class="modal"><div class="modal-handle"></div>
    <div class="modal-header"><h3>✏️ Modifier</h3><button class="modal-close" onclick="closeModal('editModal')">✕</button></div>
    <form method="POST">
      <input type="hidden" name="id" id="eId">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" id="ePrenom" class="form-control" required></div>
          <div class="form-group"><label>Nom *</label><input type="text" name="nom" id="eNom" class="form-control" required></div>
        </div>
        <div class="form-group"><label>📧 Email *</label><input type="email" name="email" id="eEmail" class="form-control" required></div>
        <div class="form-row">
          <div class="form-group"><label>🔒 Nouveau mdp</label><input type="password" name="password" class="form-control" placeholder="Vide = inchangé"></div>
          <div class="form-group"><label>📞 Téléphone</label><input type="tel" name="telephone" id="eTel" class="form-control"></div>
        </div>
        <div class="form-group"><label>📍 Adresse</label><input type="text" name="adresse" id="eAdr" class="form-control"></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('editModal')">Annuler</button><button type="submit" class="btn btn-primary">💾 Mettre à jour</button></div>
    </form>
  </div>
</div>

<?php include 'includes/layout_end.php'; ?>
<script>
function fillEdit(c){
  document.getElementById('eId').value=c.id;document.getElementById('ePrenom').value=c.prenom;
  document.getElementById('eNom').value=c.nom;document.getElementById('eEmail').value=c.email;
  document.getElementById('eTel').value=c.telephone||'';document.getElementById('eAdr').value=c.adresse||'';
  openModal('editModal');
}
</script>

<?php
require_once 'includes/config.php';
requireLogin();
$pdo=getDB();$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $prenom=trim($_POST['prenom']??'');$nom=trim($_POST['nom']??'');$tel=trim($_POST['telephone']??'');$adr=trim($_POST['adresse']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm']??'';
  if($pass&&strlen($pass)<6){$error='Mot de passe: 6 caractères minimum.';}
  elseif($pass&&$pass!==$confirm){$error='Les mots de passe ne correspondent pas.';}
  else{
    $sql="UPDATE utilisateurs SET nom=?,prenom=?,telephone=?,adresse=?";$params=[$nom,$prenom,$tel,$adr];
    if($pass){$sql.=",mot_de_passe=?";$params[]=hash('sha256',$pass);}
    $sql.=" WHERE id=?";$params[]=getUserId();
    $pdo->prepare($sql)->execute($params);
    $_SESSION['nom']=$prenom.' '.$nom;$success='Profil mis à jour ✅';
  }
}
$user=$pdo->prepare("SELECT * FROM utilisateurs WHERE id=?");$user->execute([getUserId()]);$u=$user->fetch();
$pageTitle='Mon profil — '.SITE_NAME; $topIcon = '⚙️'; $topTitle = 'Mon Profil'; include 'includes/layout.php';
?>
<div class="page-wrap">
<div style="text-align:center;margin-bottom:20px">
  <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:#fff;margin:0 auto 10px"><?=strtoupper(mb_substr($u['prenom'],0,1).mb_substr($u['nom'],0,1))?></div>
  <h2 style="font-size:20px"><?=htmlspecialchars($u['prenom'].' '.$u['nom'])?></h2>
  <span class="role-badge role-<?=$u['role']?>"><?=ucfirst($u['role'])?></span>
</div>
<?php if($error):?><div class="alert alert-error">❌ <?=htmlspecialchars($error)?></div><?php endif;?>
<?php if($success):?><div class="flash-msg"><?=htmlspecialchars($success)?></div><?php endif;?>
<div class="card">
  <div class="card-header"><h3>⚙️ Modifier mon profil</h3></div>
  <div class="card-body">
  <form method="POST">
    <div class="form-row">
      <div class="form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" value="<?=htmlspecialchars($u['prenom'])?>"></div>
      <div class="form-group"><label>Nom</label><input type="text" name="nom" class="form-control" value="<?=htmlspecialchars($u['nom'])?>"></div>
    </div>
    <div class="form-group"><label>📧 Email</label><input type="text" class="form-control" value="<?=htmlspecialchars($u['email'])?>" readonly style="background:#f5f5f5;color:var(--text-muted)"></div>
    <div class="form-group"><label>📞 Téléphone</label><input type="tel" name="telephone" class="form-control" value="<?=htmlspecialchars($u['telephone']??'')?>"></div>
    <div class="form-group"><label>📍 Adresse</label><input type="text" name="adresse" class="form-control" value="<?=htmlspecialchars($u['adresse']??'')?>"></div>
    <div class="form-row">
      <div class="form-group"><label>🔒 Nouveau mdp</label><input type="password" name="password" class="form-control" placeholder="Vide = inchangé"></div>
      <div class="form-group"><label>🔒 Confirmer</label><input type="password" name="confirm" class="form-control" placeholder="Répéter"></div>
    </div>
    <button type="submit" class="btn btn-primary btn-block" style="padding:14px">💾 Enregistrer</button>
  </form>
  </div>
</div>
<a href="logout.php" class="btn btn-danger btn-block" style="padding:14px;margin-top:8px">🚪 Se déconnecter</a>
</div>
<?php include 'includes/layout_end.php'; ?>

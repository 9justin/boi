<?php
require_once 'includes/config.php';
if(isLoggedIn()){header('Location:index.php');exit;}
$error=''; $tab=isset($_POST['tab'])?$_POST['tab']:'login';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($tab==='login'){
    $email=trim($_POST['email']??'');$pass=$_POST['password']??'';
    if(!$email||!$pass){$error='Remplissez tous les champs.';}
    else{
      $st=getDB()->prepare("SELECT * FROM utilisateurs WHERE email=? AND actif=1");$st->execute([$email]);$u=$st->fetch();
      if($u&&$u['mot_de_passe']===hash('sha256',$pass)){
        $_SESSION['user_id']=$u['id'];$_SESSION['role']=$u['role'];$_SESSION['nom']=$u['prenom'].' '.$u['nom'];$_SESSION['email']=$u['email'];
        redirect(['gerant'=>'dashboard.php','comptable'=>'comptabilite.php','chauffeur'=>'mes_livraisons.php'][$u['role']]??'catalogue.php','Bienvenue '.$u['prenom'].' 👋');
      }else{$error='Email ou mot de passe incorrect.';}
    }
  }else{
    $prenom=trim($_POST['prenom']??'');$nom=trim($_POST['nom']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm']??'';
    if(!$prenom||!$nom||!$email||!$pass){$error='Champs obligatoires manquants.';}
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Email invalide.';}
    elseif(strlen($pass)<6){$error='Mot de passe: 6 caractères min.';}
    elseif($pass!==$confirm){$error='Mots de passe différents.';}
    else{
      $pdo=getDB();$st=$pdo->prepare("SELECT id FROM utilisateurs WHERE email=?");$st->execute([$email]);
      if($st->fetch()){$error='Email déjà utilisé.';}
      else{$pdo->prepare("INSERT INTO utilisateurs(nom,prenom,email,mot_de_passe,role,telephone,adresse)VALUES(?,?,?,?,'client',?,?)")->execute([$nom,$prenom,$email,hash('sha256',$pass),trim($_POST['telephone']??''),trim($_POST['adresse']??'')]);redirect('login.php','Compte créé ! Connectez-vous 🎉');}
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,viewport-fit=cover">
  <meta name="theme-color" content="#0f3d25">
  <title><?=SITE_NAME?> — Connexion</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-left">
    <div class="auth-brand">
      <span class="brand-icon">🍾</span>
      <h1><?=SITE_NAME?></h1>
      <p>Commandez vos boissons en casier ou demi-casier, livré directement chez vous.</p>
      <div class="auth-features">
        <div class="feature-item">📦 Casier et demi-casier</div>
        <div class="feature-item">📱 Orange Money ou espèces</div>
        <div class="feature-item">🚗 Suivi livraison en temps réel</div>
        <div class="feature-item">💬 Messagerie intégrée</div>
      </div>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-card">
      <?php if($error):?><div class="alert alert-error">❌ <?=htmlspecialchars($error)?></div><?php endif;?>
      <?=flashMsg()?>
      <div class="auth-tabs">
        <button class="auth-tab <?=$tab==='login'?'active':''?>" onclick="switchTab('login')">Se connecter</button>
        <button class="auth-tab <?=$tab==='register'?'active':''?>" onclick="switchTab('register')">S'inscrire</button>
      </div>

      <!-- LOGIN -->
      <div id="formLogin" style="display:<?=$tab==='login'?'block':'none'?>">
        <div class="auth-card-header"><h2>Bon retour 👋</h2><p>Connectez-vous à votre espace</p></div>
        <form method="POST"><input type="hidden" name="tab" value="login">
          <div class="form-group"><label>📧 Email</label><input type="email" name="email" class="form-control" value="<?=htmlspecialchars($_POST['email']??'')?>" placeholder="votre@email.com" required autocomplete="email" autofocus></div>
          <div class="form-group"><label>🔒 Mot de passe</label><div class="input-password"><input type="password" id="pwd" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password"><button type="button" class="toggle-pass" onclick="document.getElementById('pwd').type=document.getElementById('pwd').type==='password'?'text':'password'">👁️</button></div></div>
          <button type="submit" class="btn btn-primary btn-block" style="padding:13px">🚀 Se connecter</button>
        </form>
        <div class="auth-divider">Comptes démo</div>
        <div class="demo-btns">
          <button onclick="fill('mbaindigssemdieudonne@gmail.com','inconnue')" class="demo-btn">👔 Gérant</button>
          <button onclick="fill('dieudonne@gmail.com','123456')" class="demo-btn">📊 Comptable</button>
        </div>
      </div>

      <!-- REGISTER -->
      <div id="formRegister" style="display:<?=$tab==='register'?'block':'none'?>">
        <div class="auth-card-header"><h2>Créer un compte</h2><p>Rejoignez BoissonsShop</p></div>
        <form method="POST"><input type="hidden" name="tab" value="register">
          <div class="form-row">
            <div class="form-group"><label>Prénom <span class="req">*</span></label><input type="text" name="prenom" class="form-control" value="<?=htmlspecialchars($_POST['prenom']??'')?>" placeholder="Jean" required autocomplete="given-name"></div>
            <div class="form-group"><label>Nom <span class="req">*</span></label><input type="text" name="nom" class="form-control" value="<?=htmlspecialchars($_POST['nom']??'')?>" placeholder="Dupont" required autocomplete="family-name"></div>
          </div>
          <div class="form-group"><label>📧 Email <span class="req">*</span></label><input type="email" name="email" class="form-control" value="<?=htmlspecialchars($_POST['email']??'')?>" placeholder="votre@email.com" required autocomplete="email"></div>
          <div class="form-row">
            <div class="form-group"><label>🔒 Mot de passe <span class="req">*</span></label><input type="password" name="password" class="form-control" placeholder="Min. 6 car." required autocomplete="new-password"></div>
            <div class="form-group"><label>🔒 Confirmer <span class="req">*</span></label><input type="password" name="confirm" class="form-control" placeholder="Répéter" required autocomplete="new-password"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>📞 Téléphone</label><input type="tel" name="telephone" class="form-control" value="<?=htmlspecialchars($_POST['telephone']??'')?>" placeholder="+235 XX XX XX XX" autocomplete="tel"></div>
            <div class="form-group"><label>📍 Adresse</label><input type="text" name="adresse" class="form-control" value="<?=htmlspecialchars($_POST['adresse']??'')?>" placeholder="Votre quartier"></div>
          </div>
          <button type="submit" class="btn btn-primary btn-block" style="padding:13px">✅ Créer mon compte</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function switchTab(t){
  document.getElementById('formLogin').style.display=t==='login'?'block':'none';
  document.getElementById('formRegister').style.display=t==='register'?'block':'none';
  document.querySelectorAll('.auth-tab').forEach((b,i)=>b.classList.toggle('active',i===(t==='login'?0:1)));
}
function fill(e,p){document.querySelector('[name=email]').value=e;document.getElementById('pwd').value=p;}
</script>
</body>
</html>

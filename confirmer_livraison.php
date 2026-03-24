<?php require_once 'includes/config.php';requireRole('chauffeur');
$id=intval($_GET['id']??0);$pdo=getDB();
$st=$pdo->prepare("SELECT * FROM commandes WHERE id=? AND chauffeur_id=?");$st->execute([$id,getUserId()]);
if(!$st->fetch()){redirect('mes_livraisons.php','Accès refusé.','error');}
$pdo->prepare("UPDATE commandes SET statut='livree',date_livraison=NOW() WHERE id=?")->execute([$id]);
redirect('mes_livraisons.php',"Livraison #$id confirmée ✅");

<?php require_once 'includes/config.php';requireRole('gerant');
if($_SERVER['REQUEST_METHOD']!=='POST'){redirect('commandes.php');}
$cid=intval($_POST['commande_id']??0);$chid=intval($_POST['chauffeur_id']??0);
if(!$cid||!$chid){redirect('commandes.php','Données invalides.','error');}
getDB()->prepare("UPDATE commandes SET chauffeur_id=?,statut='en_livraison' WHERE id=?")->execute([$chid,$cid]);
redirect("detail_commande.php?id=$cid","Chauffeur assigné 🚗");

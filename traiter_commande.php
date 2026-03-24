<?php require_once 'includes/config.php';requireRole('gerant');
$id=intval($_GET['id']??0);$action=$_GET['action']??'';
if(!$id||!in_array($action,['approuvee','refusee','livree'])){redirect('commandes.php','Action invalide.','error');}
$pdo=getDB();$pdo->prepare("UPDATE commandes SET statut=?,date_traitement=NOW(),traite_par=? WHERE id=?")->execute([$action,getUserId(),$id]);
if($action==='approuvee'){$cmd=$pdo->prepare("SELECT montant_total,mode_paiement FROM commandes WHERE id=?");$cmd->execute([$id]);$c=$cmd->fetch();$pdo->prepare("INSERT INTO transactions(commande_id,montant,mode_paiement,statut)VALUES(?,?,?,'confirme')")->execute([$id,$c['montant_total'],$c['mode_paiement']]);}
redirect('commandes.php',"Commande #$id ".['approuvee'=>'approuvée ✅','refusee'=>'refusée ❌','livree'=>'livrée 🚚'][$action]);

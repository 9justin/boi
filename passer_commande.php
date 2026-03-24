<?php require_once 'includes/config.php';requireRole('client');
if($_SERVER['REQUEST_METHOD']!=='POST'){redirect('catalogue.php');}
$panier=json_decode($_POST['panier']??'[]',true);$mode=in_array($_POST['mode_paiement']??'',['om','espece'])?$_POST['mode_paiement']:'espece';
$note=trim($_POST['note']??'');$addr=trim($_POST['adresse_livraison']??'');
if(empty($panier)){redirect('catalogue.php','Panier vide.','warning');}
$pdo=getDB();$total=0;$items=[];
foreach($panier as $it){$bid=intval($it['boisson_id']??0);$st=$pdo->prepare("SELECT * FROM boissons WHERE id=? AND actif=1");$st->execute([$bid]);$b=$st->fetch();if(!$b)continue;$c=max(0,intval($it['casiers']??0));$d=max(0,intval($it['demi_casiers']??0));if($c===0&&$d===0)continue;$sub=$c*floatval($b['prix_casier'])+$d*floatval($b['prix_demi_casier']);$total+=$sub;$items[]=['boisson_id'=>$bid,'qc'=>$c,'qd'=>$d,'pc'=>$b['prix_casier'],'pd'=>$b['prix_demi_casier'],'sub'=>$sub];}
if(empty($items)){redirect('catalogue.php','Aucun article valide.','error');}
$pdo->prepare("INSERT INTO commandes(client_id,mode_paiement,montant_total,note_client,adresse_livraison)VALUES(?,?,?,?,?)")->execute([getUserId(),$mode,$total,$note,$addr]);
$cid=$pdo->lastInsertId();
$det=$pdo->prepare("INSERT INTO details_commande(commande_id,boisson_id,quantite_casiers,quantite_demi_casiers,prix_casier,prix_demi_casier,sous_total)VALUES(?,?,?,?,?,?,?)");
foreach($items as $it)$det->execute([$cid,$it['boisson_id'],$it['qc'],$it['qd'],$it['pc'],$it['pd'],$it['sub']]);
redirect('mes_commandes.php',"Commande #$cid passée ! ".formatMontant($total)." 🎉");

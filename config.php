<?php
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','boissons_db');
define('SITE_NAME','BoissonsShop');
define('CURRENCY','FCFA');

if(session_status()===PHP_SESSION_NONE)session_start();

function getDB():PDO{
    static $pdo=null;
    if($pdo===null){
        try{$pdo=new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
        catch(PDOException $e){die('<div style="font-family:sans-serif;color:red;padding:24px"><h2>Erreur DB</h2><p>'.$e->getMessage().'</p></div>');}
    }
    return $pdo;
}
function isLoggedIn():bool{return isset($_SESSION['user_id']);}
function getRole():?string{return $_SESSION['role']??null;}
function getUserId():?int{return $_SESSION['user_id']??null;}
function getUserNom():string{return $_SESSION['nom']??'';}
function isGerant():bool{return getRole()==='gerant';}
function isComptable():bool{return getRole()==='comptable';}
function isClient():bool{return getRole()==='client';}
function isChauffeur():bool{return getRole()==='chauffeur';}
function requireLogin(string $r='login.php'):void{if(!isLoggedIn()){header("Location:$r");exit;}}
function requireRole(string $role,string $r='login.php'):void{requireLogin($r);if(getRole()!==$role){header("Location:$r?error=acces_refuse");exit;}}
function requireRoles(array $roles,string $r='login.php'):void{requireLogin($r);if(!in_array(getRole(),$roles)){header("Location:$r?error=acces_refuse");exit;}}
function sanitize(string $d):string{return htmlspecialchars(strip_tags(trim($d)));}
function formatMontant(float $m):string{return number_format($m,0,',',' ').' '.CURRENCY;}
function formatDate(string $d):string{return date('d/m/Y H:i',strtotime($d));}
function redirect(string $url,string $msg='',string $type='success'):void{if($msg)$_SESSION['flash']=['msg'=>$msg,'type'=>$type];header("Location:$url");exit;}
function flashMsg():string{if(!isset($_SESSION['flash']))return '';$f=$_SESSION['flash'];unset($_SESSION['flash']);$c=['success'=>'#27ae60','error'=>'#e74c3c','warning'=>'#f39c12','info'=>'#2980b9'];$col=$c[$f['type']]??'#27ae60';return "<div class='flash-msg' style='border-left-color:{$col}'>".htmlspecialchars($f['msg'])."</div>";}
function countUnread():int{if(!isLoggedIn())return 0;$st=getDB()->prepare("SELECT COUNT(*) FROM messages WHERE destinataire_id=? AND lu=0");$st->execute([getUserId()]);return(int)$st->fetchColumn();}
function countPending():int{if(!isGerant())return 0;return(int)getDB()->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn();}
function categoryEmoji(string $cat):string{$m=['Sodas'=>'🥤','Eaux'=>'💧','Bières'=>'🍺','Maltes'=>'🥛','Jus'=>'🍹','Thés'=>'🍵','Énergisants'=>'⚡'];return $m[$cat]??'🍾';}
function statusLabel(string $s):string{return['en_attente'=>'⏳ En attente','approuvee'=>'✅ Approuvée','refusee'=>'❌ Refusée','en_livraison'=>'🚗 En livraison','livree'=>'🚚 Livrée'][$s]??$s;}
function statusClass(string $s):string{return['en_attente'=>'badge-warning','approuvee'=>'badge-success','refusee'=>'badge-danger','en_livraison'=>'badge-info','livree'=>'badge-delivered'][$s]??'badge-warning';}
function statusCardClass(string $s):string{return['en_attente'=>'pending','approuvee'=>'approved','refusee'=>'refused','en_livraison'=>'delivering','livree'=>'delivered'][$s]??'';}

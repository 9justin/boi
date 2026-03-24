<?php
require_once 'includes/config.php';
requireLogin();
$pdo=getDB(); $uid=getUserId(); $role=getRole();
$withId=intval($_GET['with']??0);
$view=$withId?'chat':'list';

if($role==='client'){$contacts=$pdo->query("SELECT id,nom,prenom,role FROM utilisateurs WHERE role IN ('gerant','comptable') AND actif=1 ORDER BY role,nom")->fetchAll();}
else{$st=$pdo->prepare("SELECT id,nom,prenom,role FROM utilisateurs WHERE id!=? AND actif=1 ORDER BY role,nom");$st->execute([$uid]);$contacts=$st->fetchAll();}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $contenu=trim($_POST['contenu']??'');$dest=intval($_POST['destinataire_id']??0);
  if($contenu&&$dest){$pdo->prepare("INSERT INTO messages(expediteur_id,destinataire_id,contenu)VALUES(?,?,?)")->execute([$uid,$dest,$contenu]);}
  header("Location:messages.php?with=$dest");exit;
}

$withUser=null;$msgs=[];
if($withId){
  foreach($contacts as $c){if($c['id']==$withId){$withUser=$c;break;}}
  $pdo->prepare("UPDATE messages SET lu=1 WHERE destinataire_id=? AND expediteur_id=?")->execute([$uid,$withId]);
  $st=$pdo->prepare("SELECT m.*,u.prenom,u.nom FROM messages m JOIN utilisateurs u ON m.expediteur_id=u.id WHERE (m.expediteur_id=? AND m.destinataire_id=?) OR (m.expediteur_id=? AND m.destinataire_id=?) ORDER BY m.date_envoi ASC");
  $st->execute([$uid,$withId,$withId,$uid]);$msgs=$st->fetchAll();
}
$unreadMap=[];$ur=$pdo->prepare("SELECT expediteur_id,COUNT(*) c FROM messages WHERE destinataire_id=? AND lu=0 GROUP BY expediteur_id");$ur->execute([$uid]);
foreach($ur->fetchAll() as $r)$unreadMap[$r['expediteur_id']]=$r['c'];
$pageTitle='Messages — '.SITE_NAME; $topIcon = '💬'; $topTitle = 'Messages'; include 'includes/layout.php';
?>
<?php if($view==='list'):?>
<!-- Liste contacts -->
<div class="page-wrap">
  <?=flashMsg()?>
  <h2 style="font-size:18px;margin-bottom:14px">💬 Messages</h2>
  <?php if(empty($contacts)):?>
    <div class="empty-state"><span class="empty-icon">💬</span><h4>Aucun contact</h4></div>
  <?php else: foreach($contacts as $c):?>
    <a href="messages.php?with=<?=$c['id']?>" class="contact-item <?=$c['id']==$withId?'active-contact':''?>">
      <div class="contact-avatar avatar-<?=$c['role']?>"><?=strtoupper(mb_substr($c['prenom'],0,1).mb_substr($c['nom'],0,1))?></div>
      <div class="contact-info">
        <h5><?=htmlspecialchars($c['prenom'].' '.$c['nom'])?></h5>
        <p><?=ucfirst($c['role'])?></p>
      </div>
      <?php if(!empty($unreadMap[$c['id']])):?><span class="unread-dot"></span><?php endif;?>
    </a>
  <?php endforeach; endif;?>
</div>
<?php include 'includes/layout_end.php';?>

<?php else:?>
<!-- Vue chat -->
<div class="chat-page" style="height:calc(100vh - 60px)">
  <div class="chat-top-bar">
    <button class="chat-back" onclick="window.location='messages.php'">←</button>
    <?php if($withUser):?>
    <div class="contact-avatar avatar-<?=$withUser['role']?>" style="width:36px;height:36px;font-size:13px;flex-shrink:0"><?=strtoupper(mb_substr($withUser['prenom'],0,1).mb_substr($withUser['nom'],0,1))?></div>
    <div class="chat-top-info">
      <div class="chat-name"><?=htmlspecialchars($withUser['prenom'].' '.$withUser['nom'])?></div>
      <div class="chat-role"><?=ucfirst($withUser['role'])?></div>
    </div>
    <?php endif;?>
  </div>
  <div class="chat-messages" id="chatMessages">
    <?php if(empty($msgs)):?><div class="empty-state" style="padding:30px"><span class="empty-icon" style="font-size:36px">💬</span><p>Démarrez la conversation !</p></div><?php endif;?>
    <?php foreach($msgs as $m): $sent=$m['expediteur_id']==$uid;?>
    <div class="message-bubble <?=$sent?'sent':'received'?>">
      <?php if(!$sent):?><div style="font-size:10px;font-weight:700;margin-bottom:3px;opacity:.7"><?=htmlspecialchars($m['prenom'].' '.$m['nom'])?></div><?php endif;?>
      <?=nl2br(htmlspecialchars($m['contenu']))?>
      <div class="message-time"><?=date('H:i',strtotime($m['date_envoi']))?></div>
    </div>
    <?php endforeach;?>
  </div>
  <form method="POST" action="messages.php?with=<?=$withId?>" class="chat-input-area">
    <input type="hidden" name="destinataire_id" value="<?=$withId?>">
    <textarea name="contenu" class="chat-textarea" placeholder="Votre message..." required onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.form.submit()}"></textarea>
    <button type="submit" class="chat-send-btn">📤</button>
  </form>
</div>
<div id="toastBox"></div>
<script src="js/utils.js"></script>
<script>const cm=document.getElementById('chatMessages');if(cm)cm.scrollTop=cm.scrollHeight;setTimeout(()=>location.reload(),10000);</script>
<?php endif;?>

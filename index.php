<?php require_once 'includes/config.php';
if(isLoggedIn()){$d=['gerant'=>'dashboard.php','comptable'=>'comptabilite.php','chauffeur'=>'mes_livraisons.php'];header('Location:'.($d[getRole()]??'catalogue.php'));exit;}
header('Location:login.php');exit;

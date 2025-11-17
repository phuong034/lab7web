<?php
$u =$_POST['u']??'';
$p =$_POST['p']??'';
if($u=='admin' && $p=='12345'){
    if (!isset($_SESSION)) session_start();
    $_SESSION['admin']=$u;
    header('Location: index.php');
    exit;
}
header('Location: login.html');
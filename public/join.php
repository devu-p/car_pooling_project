<?php
require_once __DIR__.'/../includes/functions.php';
require_login();
$uid = $_SESSION['user_id'] ?? null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pool_id = intval($_POST['pool_id'] ?? 0);
    // Check if pool exists
    $stmt = $cn->prepare('SELECT seats FROM pools WHERE id=?'); $stmt->bind_param('i',$pool_id); $stmt->execute(); $res=$stmt->get_result()->fetch_assoc();
    if(!$res){ die('Pool not found'); }
    // Check if already joined
    $stmt = $cn->prepare('SELECT id FROM joins WHERE pool_id=? AND user_id=?'); $stmt->bind_param('ii',$pool_id,$uid); $stmt->execute(); if($stmt->get_result()->fetch_assoc()){ header('Location: /public/search.php'); exit; }
    $stmt = $cn->prepare('INSERT INTO joins (pool_id,user_id) VALUES (?,?)'); $stmt->bind_param('ii',$pool_id,$uid); $stmt->execute();
    header('Location: /public/search.php'); exit;
}
?>
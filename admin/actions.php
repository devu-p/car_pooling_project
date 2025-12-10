<?php
require_once __DIR__.'/../includes/functions.php';
require_login(); require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action = $_POST['action'] ?? '';
    if($action==='toggle_block'){
        $uid = intval($_POST['user_id'] ?? 0);
        $stmt = $cn->prepare('SELECT blocked FROM users WHERE id=?'); $stmt->bind_param('i',$uid); $stmt->execute(); $r = $stmt->get_result()->fetch_assoc();
        if($r){
            $new = $r['blocked'] ? 0 : 1;
            $stmt = $cn->prepare('UPDATE users SET blocked=? WHERE id=?'); $stmt->bind_param('ii',$new,$uid); $stmt->execute();
        }
    }
}
header('Location: index.php'); exit;
?>
<?php
require_once __DIR__.'/db.php';
if(session_status() == PHP_SESSION_NONE) session_start();

function is_logged_in(){ return !empty($_SESSION['user_id']); }
function current_user(){ global $cn; if(!is_logged_in()) return null; $stmt = $cn->prepare('SELECT id,name,email,role,blocked FROM users WHERE id=?'); $stmt->bind_param('i', $_SESSION['user_id']); $stmt->execute(); $res = $stmt->get_result(); return $res->fetch_assoc(); }
function require_login(){ if(!is_logged_in()){ header('Location: /public/user/login.php'); exit; } }
function require_admin(){ $u = current_user(); if(!$u || $u['role']!=='admin'){ http_response_code(403); echo 'Forbidden'; exit; } }
?>
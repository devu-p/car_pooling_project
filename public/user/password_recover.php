<?php
require_once __DIR__.'/../../includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email'] ?? '');
    if($email){
        // In a real system: generate token, send email. Here just show message if exists.
        $stmt = $cn->prepare('SELECT id FROM users WHERE email=?'); $stmt->bind_param('s',$email); $stmt->execute(); if($stmt->get_result()->fetch_assoc()){ $msg='If this email exists, a recovery link was sent (stub).'; } else { $msg='If this email exists, a recovery link was sent (stub).'; }
    } else $error='Enter email';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Recover Password</title><link rel="stylesheet" href="../css/style.css"></head><body>
<h2>Password Recovery</h2>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; if(!empty($msg)) echo '<p>'.htmlspecialchars($msg).'</p>'; ?>
<form method="post"><label>Email <input name="email" type="email" required></label><button>Recover</button></form>
</body></html>
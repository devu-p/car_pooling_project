<?php
require_once __DIR__.'/../../includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if(!$email || !$password){ $error='Fill email and password'; }
    else {
        $stmt = $cn->prepare('SELECT id,password,blocked FROM users WHERE email=?');
        $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result(); $u=$res->fetch_assoc();
        if(!$u){ $error='Invalid credentials'; }
        elseif($u['blocked']){ $error='Account blocked'; }
        elseif(password_verify($password, $u['password'])){
            $_SESSION['user_id'] = $u['id'];
            header('Location: /public/index.php'); exit;
        } else $error='Invalid credentials';
    }
}
$registered = isset($_GET['registered']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="../css/style.css"></head><body>
<h2>Login</h2>
<?php if($registered) echo '<p>Registration successful. Please login.</p>'; ?>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
<label>Email <input name="email" type="email" required></label>
<label>Password <input name="password" type="password" required></label>
<button>Login</button>
</form>
<p><a href="/public/user/password_recover.php">Forgot password?</a></p>
</body></html>
<?php
require_once __DIR__.'/../../includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'passenger';
    if(!$name || !$email || !$password){ $error='Please fill all required fields'; }
    else {
        // check exists
        $stmt = $cn->prepare('SELECT id FROM users WHERE email=?');
        $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
        if($res->fetch_assoc()){ $error='Email already registered'; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $cn->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss',$name,$email,$hash,$role);
            if($stmt->execute()){
                header('Location: /public/user/login.php?registered=1'); exit;
            } else $error='Database error';
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="../css/style.css"></head><body>
<h2>Register</h2>
<?php if(!empty($error)){ echo '<p class="error">'.htmlspecialchars($error).'</p>'; } ?>
<form method="post">
<label>Name <input name="name" required></label>
<label>Email <input name="email" type="email" required></label>
<label>Password <input name="password" type="password" required></label>
<label>Role
<select name="role"><option value="passenger">Passenger</option><option value="driver">Driver</option></select>
</label>
<button>Register</button>
</form>
</body></html>
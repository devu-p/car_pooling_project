<?php
require_once __DIR__.'/../includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $message = trim($_POST['message'] ?? '');
    if($name && $email && $message){ $sent = true; } else $error='Fill all fields';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Contact Us</title><link rel="stylesheet" href="css/style.css"></head><body>
<h2>Contact Us</h2>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; if(!empty($sent)) echo '<p>Message received. We will contact you.</p>'; ?>
<form method="post">
<label>Name <input name="name" required></label>
<label>Email <input name="email" type="email" required></label>
<label>Message <textarea name="message" required></textarea></label>
<button>Send</button>
</form>
</body></html>
<?php
require_once __DIR__.'/../includes/functions.php';
require_login(); require_admin();
$stmt = $cn->prepare('SELECT id,name,email,role,blocked FROM users ORDER BY id DESC'); $stmt->execute(); $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt = $cn->prepare('SELECT p.*, u.name as owner FROM pools p JOIN users u ON p.owner_id=u.id ORDER BY p.date DESC'); $stmt->execute(); $pools = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="/public/css/style.css"></head><body>
<h2>Admin Panel</h2>
<h3>Users</h3>
<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Blocked</th><th>Action</th></tr>
<?php foreach($users as $u){ echo '<tr><td>'.$u['id'].'</td><td>'.htmlspecialchars($u['name']).'</td><td>'.htmlspecialchars($u['email']).'</td><td>'.$u['role'].'</td><td>'.$u['blocked'].'</td><td><form method="post" action="actions.php"><input type="hidden" name="user_id" value="'.$u['id'].'"><button name="action" value="toggle_block">Toggle Block</button></form></td></tr>'; } ?>
</table>
<h3>Pools</h3>
<table><tr><th>ID</th><th>From</th><th>To</th><th>Date</th><th>Owner</th></tr>
<?php foreach($pools as $p){ echo '<tr><td>'.$p['id'].'</td><td>'.htmlspecialchars($p['from_location']).'</td><td>'.htmlspecialchars($p['to_location']).'</td><td>'.$p['date'].'</td><td>'.htmlspecialchars($p['owner']).'</td></tr>'; } ?>
</table>
</body></html>
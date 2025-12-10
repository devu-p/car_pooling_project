<?php
require_once __DIR__.'/../includes/functions.php';
require_login();
$u = current_user();
$stmt = $cn->prepare('SELECT * FROM pools WHERE owner_id=? ORDER BY date DESC');
$stmt->bind_param('i',$u['id']); $stmt->execute(); $pools = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>My Pools</title><link rel="stylesheet" href="css/style.css"></head><body>
<h2>My Pools</h2>
<?php if(empty($pools)) echo '<p>You have no pools yet.</p>'; ?>
<table><tr><th>From</th><th>To</th><th>Date</th><th>Time</th><th>Seats</th><th>Contribution</th></tr>
<?php foreach($pools as $p){ echo '<tr><td>'.htmlspecialchars($p['from_location']).'</td><td>'.htmlspecialchars($p['to_location']).'</td><td>'.$p['date'].'</td><td>'.$p['time'].'</td><td>'.$p['seats'].'</td><td>'.$p['contribution'].'</td></tr>'; } ?>
</table>
</body></html>
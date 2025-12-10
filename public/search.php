<?php
require_once __DIR__.'/../includes/functions.php';
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$date = $_GET['date'] ?? '';
$query = 'SELECT p.*, u.name as owner_name FROM pools p JOIN users u ON p.owner_id=u.id WHERE 1=1';
$params = [];
$types = '';
if($from){ $query .= ' AND p.from_location LIKE ?'; $params[] = '%'.$from.'%'; $types .= 's'; }
if($to){ $query .= ' AND p.to_location LIKE ?'; $params[] = '%'.$to.'%'; $types .= 's'; }
if($date){ $query .= ' AND p.date = ?'; $params[] = $date; $types .= 's'; }
$query .= ' ORDER BY p.date ASC';
$stmt = $cn->prepare($query);
if(count($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute(); $pools = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Search Pools</title><link rel="stylesheet" href="css/style.css"></head><body>
<h2>Search Pools</h2>
<form method="get">
<label>From <input name="from" value="<?php echo htmlspecialchars($from); ?>"></label>
<label>To <input name="to" value="<?php echo htmlspecialchars($to); ?>"></label>
<label>Date <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>"></label>
<button>Search</button>
</form>
<?php if($pools){ ?>
<table><tr><th>From</th><th>To</th><th>Date</th><th>Time</th><th>Seats</th><th>Contribution</th><th>Owner</th><th>Action</th></tr>
<?php foreach($pools as $p){ echo '<tr><td>'.htmlspecialchars($p['from_location']).'</td><td>'.htmlspecialchars($p['to_location']).'</td><td>'.$p['date'].'</td><td>'.$p['time'].'</td><td>'.$p['seats'].'</td><td>'.$p['contribution'].'</td><td>'.htmlspecialchars($p['owner_name']).'</td><td>';
if(isset($_SESSION['user_id'])){ echo '<form method="post" action="/public/join.php"><input type="hidden" name="pool_id" value="'.$p['id'].'"><button>Join</button></form>'; } else { echo '<a href="/public/user/login.php">Login to Join</a>'; }
echo '</td></tr>'; } ?>
</table>
<?php } else { echo '<p>No pools found.</p>'; } ?>
</body></html>
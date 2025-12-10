<?php
require_once __DIR__.'/../includes/functions.php';
require_login();
$u = current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $from = trim($_POST['from_location'] ?? '');
    $to = trim($_POST['to_location'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $seats = intval($_POST['seats'] ?? 1);
    $contribution = floatval($_POST['contribution'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    if(!$from || !$to || !$date || !$time){ $error='Please fill required fields'; }
    else {
        $stmt = $cn->prepare('INSERT INTO pools (owner_id,from_location,to_location,date,time,seats,contribution,notes) VALUES (?,?,?,?,?,?,?,?)');
        $stmt->bind_param('isssiids',$u['id'],$from,$to,$date,$time,$seats,$contribution,$notes);
        if($stmt->execute()){ header('Location: /public/my_pools.php'); exit; } else $error='DB error';
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Pool</title><link rel="stylesheet" href="css/style.css"></head><body>
<h2>Create Car Pool</h2>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
<label>From <input name="from_location" required></label>
<label>To <input name="to_location" required></label>
<label>Date <input type="date" name="date" required></label>
<label>Time <input type="time" name="time" required></label>
<label>Seats <input type="number" name="seats" min="1" value="1"></label>
<label>Contribution (₹) <input name="contribution" type="number" step="0.01" value="0.00"></label>
<label>Notes <textarea name="notes"></textarea></label>
<button>Create Pool</button>
</form>
</body></html>
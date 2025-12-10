<?php
require_once __DIR__.'/../includes/functions.php';
$u = current_user();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Car Pooling System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><h1>Car Pooling System</h1>
<nav>
<a href="/public/index.php">Home</a> |
<a href="/public/search.php">Search</a> |
<?php if(!$u){ ?>
<a href="/public/user/register.php">Register</a> |
<a href="/public/user/login.php">Login</a>
<?php } else { ?>
<a href="/public/create_pool.php">Create Car Pool</a> |
<a href="/public/my_pools.php">My Pools</a> |
<?php if($u['role']==='admin'){ ?><a href="/admin/index.php">Admin</a> |<?php } ?>
<span>Hi <?php echo htmlspecialchars($u['name']); ?></span> |
<a href="/public/logout.php">Logout</a>
<?php } ?>
</nav>
</header>
<main>
<h2>About Car Pooling</h2>
<p>Car pooling (car-sharing, ride-sharing) is the sharing of car journeys so more than one person travels in a car. It reduces travel costs, fuel, emissions, congestion and need for parking.</p>
<h3>How it Works</h3>
<p>Drivers and passengers offer and search for journeys. After finding a match they contact each other to arrange details like costs, meeting points and luggage space.</p>

<h3>Features</h3>
<ul>
<li>Admin, Passenger/Driver, Visitor roles</li>
<li>Create Car Pool: drivers/passengers can publish routes, date, time, seats and contributions</li>
<li>Search Journey and by date</li>
<li>Password recovery and Contact form</li>
</ul>

</main>
<footer><small>Car Pooling Project - Generated</small></footer>
</body></html>
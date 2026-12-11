<?php
session_start();

//Session protection
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username  = $_SESSION['username'];
$initial   = strtoupper(mb_substr($username, 0, 1));
$loginTime = $_SESSION['login_time'] ?? time();

//Time-based greeting
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dash">
    <div class="topbar">
      <div class="brand"><span class="dot"></span> Secure Portal</div>
      <div class="user-chip">
        <span class="avatar"><?= htmlspecialchars($initial) ?></span>
        <span><?= htmlspecialchars($username) ?></span>
        <a class="btn btn-small" href="logout.php">Logout</a>
      </div>
    </div>

    <div class="hero">
      <p class="eyebrow"><?= $greeting ?></p>
      <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
      <p>You have been authenticated against the MySQL database and your session is active.</p>
    </div>
  </div>
</body>
</html>
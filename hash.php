<?php
//Visit http://localhost/login_project/hash.php once, then delete this file.

require 'db.php';

$username = 'Constanza Hopkins';
$plain    = 'Marsh03221';
$hash     = password_hash($plain, PASSWORD_DEFAULT);

echo "Hash for '$plain':<br><code>$hash</code><br><br>";

$stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO users (username, password_hash) VALUES (?, ?)');
mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
mysqli_stmt_execute($stmt);

echo mysqli_stmt_affected_rows($stmt) > 0
    ? "Test user '$username' inserted."
    : "User '$username' already exists (nothing changed).";
echo '<br><br><strong>Delete hash.php now.</strong> <a href="login.php">Go to login</a>';
<?php
//XAMPP defaults: user "root", empty password
$conn = mysqli_connect('localhost', 'root', '', 'user_auth');
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
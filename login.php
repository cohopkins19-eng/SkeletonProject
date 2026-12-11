<?php
session_start();

// Already logged in redirect to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Get username and password from $_POST
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    //Prepared statement (prevents SQL injection) + execute
    $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    //Verify submitted password against stored hash
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password_hash'])) {
            //Success: store session and redirect
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            $_SESSION['login_time'] = time();
            header("Location: dashboard.php");
            exit();
        }
    }
    //Failure (same message for unknown user or wrong password)
    $error = "Invalid username or password.";
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <h1>Login</h1>
    <p class="subtitle">Sign in to access your dashboard</p>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Enter your username" required
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autofocus>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter your password" required>

      <div class="error" id="jsError" style="display:none"></div>
      <button type="submit">Login</button>
    </form>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function (e) {
      const u = document.getElementById('username').value.trim();
      const p = document.getElementById('password').value;
      if (!u || !p) {
        e.preventDefault();
        const box = document.getElementById('jsError');
        box.textContent = 'Username and password are required.';
        box.style.display = 'block';
      }
    });
  </script>
</body>
</html>
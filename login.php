<?php
require 'db.php';
session_start();

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($username === '' || $password === ''){
        $error = 'Enter username and password.';
    } else {
        // Using SHA2 for simple hashing to match insert (for demo). In production use password_hash().
        $hash = hash('sha256', $password);
        $stmt = $conn->prepare("SELECT user_id, username FROM users WHERE username=? AND password=?");
        $stmt->bind_param('ss', $username, $hash);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows === 1){
            $row = $res->fetch_assoc();
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <br>
    <br>
    <br>
    <br>
<center>
  <meta charset="utf-8"> 
  
  <title>Login - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body class="centered">
  <div class="card">
    <h2>CleanCare - Login</h2>
    <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input name="username" required>
      <label>Password</label>
      <input name="password" type="password" required>
      <button type="submit">Login</button>
    </form>
    </center>
    
  </div>
</body>
</html>

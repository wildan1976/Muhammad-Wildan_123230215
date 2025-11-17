<?php
session_start();
require 'config.php';
$msg = '';
if(isset($_POST['action']) && $_POST['action']=='login'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['role']=$user['role'];
        header('Location: dashboard.php');
        exit;
    } else { $msg = "Login gagal: username atau password salah."; }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Airline Booking</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
  <h1>Airline Booking</h1>
  <?php if($msg): ?><div class="alert"><?=$msg?></div><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <input type="hidden" name="action" value="login">
    <button class="btn">Login</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Register</a></p>
</div>
</body>
</html>

<?php
session_start();
require 'config.php';
$msg='';
if(isset($_POST['action']) && $_POST['action']=='register'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = 'user';
    // simple check
    if(strlen($username)<3){ $msg="Username minimal 3 karakter."; }
    else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $stmt->execute([$username]);
        if($stmt->fetch()){ $msg="Username sudah terpakai."; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
            $stmt->execute([$username,$hash,$role]);
            $msg = "Registrasi berhasil. Silakan login.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register - Airline Booking</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
  <h1>Register</h1>
  <?php if($msg): ?><div class="alert"><?=$msg?></div><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <input type="hidden" name="action" value="register">
    <button class="btn">Register</button>
  </form>
  <p>Sudah punya akun? <a href="index.php">Login</a></p>
</div>
</body>
</html>

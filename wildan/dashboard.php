<?php
session_start();
require 'config.php';
$role = $_SESSION['role'] ?? null;
$username = $_SESSION['username'] ?? null;
$msg = $_GET['msg'] ?? '';
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <div class="brand">Airline Booking</div>
  <div class="nav">
    <?php if($username): ?>
      <span>Hi, <?=$username?> (<?=$role?>)</span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="index.php">Login</a>
    <?php endif; ?>
  </div>
</div>
<div class="container">
<?php if($msg): ?><div class="alert"><?=$msg?></div><?php endif; ?>

<?php if($role=='admin'): ?>
  <h2>Dashboard Admin</h2>
  <a class="btn" href="flight_add.php">Tambah Flight</a>
  <table class="table">
    <tr><th>ID</th><th>Flight</th><th>From</th><th>To</th><th>Price</th><th>Aksi</th></tr>
    <?php
    foreach($pdo->query("SELECT * FROM flights ORDER BY id DESC") as $r){
      echo "<tr><td>{$r['id']}</td><td>{$r['code']}</td><td>{$r['src']}</td><td>{$r['dst']}</td><td>{$r['price']}</td>
      <td><a href='flight_edit.php?id={$r['id']}'>Edit</a> | <a href='flight_delete.php?id={$r['id']}'>Delete</a></td></tr>";
    }
    ?>
  </table>

<?php else: ?>
  <h2>Dashboard User</h2>
  <table class="table">
    <tr><th>Flight</th><th>From</th><th>To</th><th>Price</th><th>Aksi</th></tr>
    <?php
    foreach($pdo->query("SELECT * FROM flights ORDER BY id DESC") as $r){
      echo "<tr><td>{$r['code']}</td><td>{$r['src']}</td><td>{$r['dst']}</td><td>{$r['price']}</td><td>";
      if($username) echo "<a href='book.php?id={$r['id']}'>Pesan</a>";
      else echo "<a href='index.php'>Login</a>";
      echo "</td></tr>";
    }
    ?>
  </table>
<?php endif; ?>
</div></body></html>

<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])){ header('Location: index.php?msg=Login required'); exit; }
$id = $_GET['id'] ?? null;
if(!$id) header('Location: dashboard.php');
$flight = $pdo->prepare("SELECT * FROM flights WHERE id=?")->execute([$id]);
$flight = $pdo->prepare("SELECT * FROM flights WHERE id=?");
$flight->execute([$id]); $f = $flight->fetch(PDO::FETCH_ASSOC);
if(!$f) header('Location: dashboard.php');
if(isset($_POST['action']) && $_POST['action']=='book'){
    $pdo->prepare("INSERT INTO bookings (user_id,flight_id,booked_at) VALUES (?,?,datetime('now'))")
        ->execute([$_SESSION['user_id'],$id]);
    header('Location: dashboard.php?msg=Booking successful');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Book Flight</title><link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <h2>Pesan Flight <?=htmlspecialchars($f['code'])?></h2>
  <p>From: <?=$f['src']?> — To: <?=$f['dst']?> — Price: <?=$f['price']?></p>
  <form method="post">
    <input type="hidden" name="action" value="book">
    <button class="btn">Konfirmasi Pesan</button>
  </form>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>

<?php
session_start();
require 'config.php';
if(($_SESSION['role'] ?? '')!='admin'){ header('Location: dashboard.php?msg=Access denied'); exit;}
$id = $_GET['id'] ?? null;
if(!$id) header('Location: dashboard.php');
$stmt = $pdo->prepare("SELECT * FROM flights WHERE id=?"); $stmt->execute([$id]); $f = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$f) header('Location: dashboard.php');
if(isset($_POST['action']) && $_POST['action']=='save'){
    $pdo->prepare("UPDATE flights SET code=?,src=?,dst=?,price=? WHERE id=?")
        ->execute([$_POST['code'],$_POST['src'],$_POST['dst'],$_POST['price'],$id]);
    header('Location: dashboard.php?msg=Flight updated');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Flight</title><link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <h2>Edit Flight</h2>
  <form method="post">
    <input name="code" value="<?=htmlspecialchars($f['code'])?>" required>
    <input name="src" value="<?=htmlspecialchars($f['src'])?>" required>
    <input name="dst" value="<?=htmlspecialchars($f['dst'])?>" required>
    <input name="price" value="<?=htmlspecialchars($f['price'])?>" required>
    <input type="hidden" name="action" value="save">
    <button class="btn">Simpan</button>
  </form>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>

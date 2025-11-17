<?php
session_start();
require 'config.php';
if(($_SESSION['role'] ?? '')!='admin'){ header('Location: dashboard.php?msg=Access denied'); exit;}
$msg='';
if(isset($_POST['action']) && $_POST['action']=='save'){
    $code=$_POST['code']; $src=$_POST['src']; $dst=$_POST['dst']; $price=$_POST['price'];
    $pdo->prepare("INSERT INTO flights (code,src,dst,price) VALUES (?,?,?,?)")->execute([$code,$src,$dst,$price]);
    header('Location: dashboard.php?msg=Flight added');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tambah Flight</title><link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <h2>Tambah Flight</h2>
  <form method="post">
    <input name="code" placeholder="Kode flight" required>
    <input name="src" placeholder="From" required>
    <input name="dst" placeholder="To" required>
    <input name="price" placeholder="Price" required>
    <input type="hidden" name="action" value="save">
    <button class="btn">Simpan</button>
  </form>
  <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>

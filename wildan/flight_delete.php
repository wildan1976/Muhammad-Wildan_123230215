<?php
session_start();
require 'config.php';
if(($_SESSION['role'] ?? '')!='admin'){ header('Location: dashboard.php?msg=Access denied'); exit;}
$id = $_GET['id'] ?? null;
if($id){ $pdo->prepare("DELETE FROM flights WHERE id=?")->execute([$id]); }
header('Location: dashboard.php?msg=Flight deleted');
exit;

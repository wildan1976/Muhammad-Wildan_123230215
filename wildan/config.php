<?php
// Minimal config using SQLite (no install required)
$dsn = "sqlite:" . __DIR__ . "/database.sqlite";
$pdo = new PDO($dsn);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// initialize tables if missing
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE,
  password TEXT,
  role TEXT
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS flights (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT,
  src TEXT,
  dst TEXT,
  price REAL
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  flight_id INTEGER,
  booked_at TEXT
)");

// seed default users (admin / user)
$check = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($check == 0) {
    $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)")
        ->execute(['admin', password_hash('AdminPass123', PASSWORD_DEFAULT), 'admin']);

    $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)")
        ->execute(['user', password_hash('UserPass123', PASSWORD_DEFAULT), 'user']);
}

// seed sample flights
$checkf = $pdo->query("SELECT COUNT(*) FROM flights")->fetchColumn();
if ($checkf == 0) {
    $pdo->prepare("INSERT INTO flights (code,src,dst,price) VALUES (?,?,?,?)")
        ->execute(['FL001', 'Jakarta', 'Bali', 750000]);

    $pdo->prepare("INSERT INTO flights (code,src,dst,price) VALUES (?,?,?,?)")
        ->execute(['FL002', 'Jakarta', 'Surabaya', 450000]);
}
?>

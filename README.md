<?php
$host = '127.0.0.1';     // 先用 127.0.0.1，避免 localhost/IPv6 怪問題
$user = 'root';
$pass = '';              // XAMPP 預設空白
$db   = 'practice';      // ← 請確認和 Workbench 的 schema 名一樣

// 用 mysqli_init + INIT_COMMAND，在握手前先送 SET NAMES，修正 charset(255)
$mysqli = mysqli_init();
if (!$mysqli) { die('mysqli_init() 失敗'); }

mysqli_options($mysqli, MYSQLI_INIT_COMMAND, "SET NAMES 'utf8mb4'");

if (!mysqli_real_connect($mysqli, $host, $user, $pass, $db, 3306, null, 0)) {
    die('連線失敗: (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
}

if (!mysqli_set_charset($mysqli, 'utf8mb4')) {
    die('設定字元集失敗: ' . mysqli_error($mysqli));
}

$conn = $mysqli;  // 讓其他檔案沿用 $conn
?>

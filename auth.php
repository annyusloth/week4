<?php
// 登入檢查與session啟動
if (session_status() === PHP_SESSION_NONE) session_start();

// 五組帳號、密碼、姓名、身分（關聯式陣列）
$users = [
  "root"  => ["password" => "password", "name" => "管理員", "role" => "teacher"],
  "user1" => ["password" => "pw1", "name" => "小明",   "role" => "student"],
  "user2" => ["password" => "pw2", "name" => "小華",   "role" => "student"],
  "user3" => ["password" => "pw3", "name" => "小美",   "role" => "student"],
  "user4" => ["password" => "pw4", "name" => "小強",   "role" => "student"],
];

function is_logged_in() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        $redirect = urlencode($_SERVER["REQUEST_URI"]);
        header("Location: login.php?redirect=$redirect");
        exit();
    }
}

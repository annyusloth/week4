<?php
$host = '127.0.0.1';     // 避免 localhost / IPv6 問題
$user = 'root';          // 預設帳號
$pass = '';              // XAMPP 預設密碼為空
$db   = 'practice';      // 你的資料庫名稱

$mysqli = mysqli_init();

// 先設定連線選項，指定 utf8mb4 編碼（避免 charset(255)）
mysqli_options($mysqli, MYSQLI_SET_CHARSET_NAME, "utf8mb4");
mysqli_options($mysqli, MYSQLI_INIT_COMMAND, "SET NAMES utf8mb4");

// 建立連線
if (!mysqli_real_connect($mysqli, $host, $user, $pass, $db)) {
    die("❌ 連線失敗：" . mysqli_connect_error());
}

// 再保險一次設定編碼
mysqli_set_charset($mysqli, "utf8mb4");

// 把 $mysqli 指給 $conn，方便其他程式引用
$conn = $mysqli;
?>
<?php
require_once 'db.php';
echo "✅ 連線成功：" . mysqli_get_host_info($conn);
?>

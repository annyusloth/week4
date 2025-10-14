ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';
FLUSH PRIVILEGES;
<?php
require_once 'db.php';
echo 'OK: ' . mysqli_get_host_info($conn);
require_once 'db.php';

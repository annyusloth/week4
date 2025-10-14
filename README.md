<?php
session_start();

if (!isset($_SESSION['account'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

$title = "首頁";
include "header.php";
include "db.php"; // 🔹 記得連線資料庫
?>

<div class="container my-5">
  <div class="row mb-4">
    <?php
    // 從資料庫讀取 events 資料
    $sql = "SELECT * FROM events WHERE is_active = 1 ORDER BY sort ASC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="col-md-6 mb-4">';
            echo '  <div class="card h-100 bg-white text-dark">';
            echo '    <div class="card-body d-flex flex-column">';
            echo '      <h3 class="card-title">' . htmlspecialchars($row["title"]) . '</h3>';
            echo '      <p class="card-text">' . nl2br(htmlspecialchars($row["summary"])) . '</p>';
            echo '      <div class="mt-auto text-end">';
            echo '        <a href="' . htmlspecialchars($row["link"]) . '" class="btn btn-primary">報名去</a>';
            echo '      </div>';
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
    } else {
        echo "<p class='text-center'>目前沒有可報名的活動。</p>";
    }

    mysqli_close($conn);
    ?>
  </div>
</div>

<?php include "footer.php"; ?>

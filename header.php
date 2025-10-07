
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>首頁</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">活動報名系統</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav me-auto">
        <a class="nav-link" href="index.php">首頁</a>
        <a class="nav-link" href="status.php">迎新茶會</a>
        <a class="nav-link" href="conference.php">資管一日營</a>
      </div>
      <div class="navbar-nav">
        <?php if (isset($_SESSION['user'])): ?>
          <span class="navbar-text me-2">歡迎，<?= htmlspecialchars($_SESSION['user']['name']) ?> (<?= $_SESSION['user']['role'] === 'teacher' ? '老師' : '學生' ?>)</span>
          <a class="nav-link" href="logout.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>">登出</a>
        <?php else: ?>
          <a class="nav-link" href="login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>">登入</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container">
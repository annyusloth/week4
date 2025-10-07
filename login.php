<?php
include 'auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account = $_POST['account'] ?? '';
    $password = $_POST['password'] ?? '';
    global $users;
    if (isset($users[$account]) && $users[$account]['password'] === $password) {
        $_SESSION['user'] = [
            'account' => $account,
            'name' => $users[$account]['name'],
            'role' => $users[$account]['role']
        ];
        $redirect = $_GET['redirect'] ?? 'index.php';
        header('Location: ' . urldecode($redirect));
        exit();
    } else {
        $error = '帳號或密碼錯誤';
    }
}
?>
<?php include 'header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2 class="mb-4">登入</h2>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">帳號</label>
        <input type="text" name="account" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">密碼</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">登入</button>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>

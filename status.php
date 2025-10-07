<?php include 'auth.php'; require_login(); include 'header.php'; ?>
<h2 class="mb-4">迎新茶會報名</h2>
<form method="post" class="mb-3">
  
  <div class="mb-3">
    <label class="form-label">晚餐需求</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="meal" id="meal_yes" value="yes" required>
      <label class="form-check-label" for="meal_yes">需要用餐</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="meal" id="meal_no" value="no">
      <label class="form-check-label" for="meal_no">不需要用餐</label>
    </div>
  </div>
  <button type="submit" class="btn btn-primary">送出</button>
</form>
<?php
$fee = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars($_SESSION['user']['name']);
  $role = $_SESSION['user']['role'];
  $meal = $_POST['meal'];
  if ($role === 'teacher') {
    $fee = 0;
  } else if ($role === 'student') {
    $fee = ($meal === 'yes') ? 60 : 0;
  }
  echo "<div class='alert alert-info'>";
  echo "{$name}，您的報名費用為 <strong>{$fee} 元</strong>。";
  echo "</div>";
}
?>
<?php include 'footer.php'; ?>
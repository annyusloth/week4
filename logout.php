<?php
include 'auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

unset($_SESSION['user']);
$redirect = $_GET['redirect'] ?? 'index.php';
header('Location: ' . urldecode($redirect));
exit();

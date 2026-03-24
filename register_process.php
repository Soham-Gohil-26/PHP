<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: register.php");
    exit;
}

$username = trim($_POST["username"] ?? '');
$email    = trim($_POST["email"] ?? '');
$password = trim($_POST["password"] ?? '');

// ── Validation ──────────────────────────────────────────────
$errors = [];

if (empty($username) || strlen($username) < 3) {
    $errors[] = "Username must be at least 3 characters.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters.";
}

if (!empty($errors)) {
    $_SESSION['error'] = implode(' ', $errors);
    $_SESSION['old']   = ['username' => $username, 'email' => $email];
    header("location: register.php");
    exit;
}

// ── Duplicate email check ────────────────────────────────────
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
if ($stmt->rowCount() > 0) {
    $_SESSION['error'] = "An account with this email already exists.";
    $_SESSION['old']   = ['username' => $username, 'email' => $email];
    header("location: register.php");
    exit;
}

// ── Insert user ──────────────────────────────────────────────
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)"
);
$stmt->execute([
    ':username' => $username,
    ':email'    => $email,
    ':password' => $hashed,
]);

$_SESSION['success'] = "Account created! Please sign in.";
header("location: login.php");
exit;

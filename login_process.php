<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: login.php");
    exit;
}

$email    = trim($_POST["email"] ?? '');
$password = trim($_POST["password"] ?? '');

// ── Basic validation ─────────────────────────────────────────
if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Please fill in all fields.";
    header("location: login.php");
    exit;
}

// ── Lookup user by email ─────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT id, username, email, password FROM users WHERE email = :email LIMIT 1"
);
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ── Verify password (constant-time compare prevents timing attacks) ───
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['error'] = "Incorrect email or password. Please try again.";
    header("location: login.php");
    exit;
}

// ── Regenerate session ID to prevent fixation ─────────────────
session_regenerate_id(true);

$_SESSION['loggedin']  = true;
$_SESSION['id']        = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['email']     = $user['email'];

header("location: dashboard.php");
exit;

<?php
session_start();
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account – UserSystem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="card-icon">✨</div>
        <h1>Create Account</h1>
        <p class="subtitle">Join us today — it's completely free</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="register_process.php" method="post" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <input type="text" id="username" name="username"
                           placeholder="e.g. johndoe"
                           value="<?= htmlspecialchars($_SESSION['old']['username'] ?? '') ?>"
                           required autocomplete="username">
                    <span class="icon">👤</span>
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com"
                           value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>"
                           required autocomplete="email">
                    <span class="icon">✉️</span>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="Min. 8 characters"
                           required autocomplete="new-password">
                    <span class="icon">🔒</span>
                </div>
            </div>
            <?php unset($_SESSION['old']); ?>
            <button type="submit" class="btn">Create Account →</button>
        </form>

        <div class="card-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
    </div>
</body>
</html>

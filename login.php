<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In – UserSystem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="card-icon">🔑</div>
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to continue to your account</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login_process.php" method="post" novalidate>
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com"
                           required autocomplete="email">
                    <span class="icon">✉️</span>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="Your password"
                           required autocomplete="current-password">
                    <span class="icon">🔒</span>
                </div>
            </div>
            <button type="submit" class="btn">Sign In →</button>
        </form>

        <div class="card-footer">
            Don't have an account? <a href="register.php">Create one</a>
        </div>
    </div>
</body>
</html>

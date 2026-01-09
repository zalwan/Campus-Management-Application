<?php
session_start();
if (!empty($_SESSION['user'])) {
    header('Location: /index.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Campus Management</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card" style="max-width:420px;margin:60px auto;">
            <div class="hero" style="margin-bottom:16px;">
                <div>
                    <h1>Welcome Back</h1>
                    <p>Sign in to manage lecturers and courses.</p>
                </div>
            </div>
            <?php if ($flash): ?>
                <div class="error"><?php echo htmlspecialchars($flash); ?></div>
            <?php endif; ?>
            <form action="/auth/process_login.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button class="button" type="submit">Login</button>
            </form>
            <p class="small" style="margin-top:12px;">Default login: admin / admin123</p>
        </div>
    </div>
</body>
</html>

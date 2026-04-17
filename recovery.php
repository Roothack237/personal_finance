<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recover Password - PocketLux</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="glass-card" style="width: 100%; max-width: 400px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <?php include 'assets/logo.php'; ?>
                <h2 style="margin-top: 1rem; font-size: 1.5rem; font-family: var(--font-primary);">Password Recovery</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">Enter your email and we'll send you a link to reset your password.</p>
            </div>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="name@example.com">
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 1rem;">Send Reset Link</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                <a href="login.php">Back to Sign In</a>
            </div>
        </div>
    </div>
    <script src="js/app.js"></script>
</body>
</html>

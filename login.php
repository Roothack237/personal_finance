<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PocketLux</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="glass-card" style="width: 100%; max-width: 400px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <?php include 'assets/logo.php'; ?>
                <p style="color: var(--text-muted); margin-top: 1rem; font-family: var(--font-display); font-size: 0.9rem; letter-spacing: 2px;">YOUR FINANCES, REFINED.</p>
            </div>

            <form action="dashboard.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="name@example.com">
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between;">
                        <label for="password">Password</label>
                        <a href="recovery.php" style="font-size: 0.85rem;">Forgot Password?</a>
                    </div>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 1rem;">Sign In</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                <span style="color: var(--text-muted);">Don't have an account? </span>
                <a href="signup.php">Sign Up</a>
            </div>
        </div>
    </div>
    <script src="js/app.js"></script>
</body>
</html>

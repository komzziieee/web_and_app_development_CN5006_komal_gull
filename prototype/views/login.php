<?php

require_once __DIR__ . '../../init.php';
if (AuthController::isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = AuthController::login($_POST);

    if ($result['success']) {
        header('Location: ' . $result['redirect']);
        exit();
    } else {
        $error = $result['message'];
    }
}

if (isset($_GET['registered']) && $_GET['registered'] === 'true') {
    $success = 'Registration successful! Please log in with your credentials.';
}
$page_title = 'Login | Metropolitan College Athens';
$page_description = 'Sign in to your Metropolitan College account';
$base_url = '../';



include INCLUDES_PATH . '/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <a href="../index.php" class="back-link">
            ← Back to Home
        </a>

        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">M<span>C</span></div>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to access your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form id="login-form" method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="identifier">Email or Username</label>
                    <input type="text"
                           id="identifier"
                           name="identifier"
                           class="form-input"
                           placeholder="Enter your email or username"
                           value="<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input"
                           placeholder="Enter your password"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Sign In</button>
                </div>
            </form>

            <div class="form-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>
</div>

<?php

include INCLUDES_PATH . '/footer.php';
?>
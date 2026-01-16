<?php


require_once __DIR__ . '/../init.php';

if (AuthController::isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = AuthController::register($_POST);
    if ($result['success']) {
        header('Location: login.php?registered=true');
        exit();
    } else {
        $error = $result['message'];
    }
}

$page_title = 'Register | Metropolitan College Athens';
$page_description = 'Create your Metropolitan College account';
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
                <h1 class="auth-title">Create Account</h1>
                <p class="auth-subtitle">Join Metropolitan College community</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form id="register-form" method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-input"
                           placeholder="Choose a username"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-input"
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input"
                           placeholder="Create a password (min 8 characters)"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           class="form-input"
                           placeholder="Confirm your password"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Role</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" 
                                   name="role" 
                                   value="student"
                                   id="role_student"
                                   <?php echo (!isset($_POST['role']) || $_POST['role'] === 'student') ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span class="radio-label">Student</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" 
                                   name="role" 
                                   value="professor"
                                   id="role_professor"
                                   <?php echo (isset($_POST['role']) && $_POST['role'] === 'professor') ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span class="radio-label">Professor</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="registration_code">Registration Code</label>
                    <input type="text"
                           id="registration_code"
                           name="registration_code"
                           class="form-input"
                           placeholder="Enter code"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Create Account</button>
                </div>
            </form>

            <div class="form-footer">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </div>
</div>

<style>
.radio-group {
    display: flex;
    gap: 20px;
}

.radio-option {
    flex: 1;
    display: flex;
    align-items: center;
    padding: 16px;
    border: 2px solid rgba(0,0,0,0.1);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.radio-option:hover {
    border-color: var(--primary-color);
    background: rgba(99, 102, 241, 0.05);
}

.radio-option input[type="radio"] {
    display: none;
}

.radio-option input[type="radio"]:checked + .radio-custom {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.radio-option input[type="radio"]:checked + .radio-custom::after {
    transform: scale(1);
}

.radio-custom {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(0,0,0,0.2);
    border-radius: 50%;
    margin-right: 12px;
    position: relative;
    transition: all 0.3s ease;
}

.radio-custom::after {
    content: '';
    width: 10px;
    height: 10px;
    background: white;
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.3s ease;
}

.radio-label {
    font-weight: 500;
}
</style>

<?php
include INCLUDES_PATH . '/footer.php';
?>
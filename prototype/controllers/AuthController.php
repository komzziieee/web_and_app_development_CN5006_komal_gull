<?php

require_once __DIR__ . '/../init.php';

class AuthController {
    
    public static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
 
    public static function register($data) {
        $user = new User();
        
        
        if (empty($data['username']) || empty($data['email']) ||
            empty($data['password']) || empty($data['confirm_password']) ||
            empty($data['registration_code']) || empty($data['role'])) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }
        
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format.'];
        }

        
        if ($data['password'] !== $data['confirm_password']) {
            return ['success' => false, 'message' => 'Passwords do not match.'];
        }

        
        if (strlen($data['password']) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters.'];
        }
        
        
        $expectedCode = ($data['role'] === 'student') ? User::STUDENT_CODE : User::PROFESSOR_CODE;
        if ($data['registration_code'] !== $expectedCode) {
            return ['success' => false, 'message' => 'Invalid registration code for selected role.'];
        }

        
        if ($user->emailExists($data['email'])) {
            return ['success' => false, 'message' => 'Email already registered.'];
        }

        
        if ($user->usernameExists($data['username'])) {
            return ['success' => false, 'message' => 'Username already taken.'];
        }
        
        $user->username = htmlspecialchars(trim($data['username']));
        $user->email = htmlspecialchars(trim($data['email']));
        $user->password = $data['password'];
        $user->role_id = ($data['role'] === 'student') ? User::ROLE_STUDENT : User::ROLE_PROFESSOR;
        
        if ($user->create()) {
            return ['success' => true, 'message' => 'Registration successful!'];
        }

        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }

    public static function login($data) {
        self::initSession();
        
        if (empty($data['identifier']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Username/Email and password are required.'];
        }
        
        $user = new User();
        $userData = $user->findByIdentifier($data['identifier']);
        
        if (!$userData) {
            return ['success' => false, 'message' => 'Invalid username/email or password.'];
        }

        if (!password_verify($data['password'], $userData['password'])) {
            return ['success' => false, 'message' => 'Invalid username/email or password.'];
        }
        
        
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['username'] = $userData['username'];
        $_SESSION['role_id'] = $userData['role_id'];
        $_SESSION['logged_in'] = true;
        $redirectPath = 'dashboard.php';
        if (strpos($_SERVER['PHP_SELF'], '/views/') !== false) {
            $redirectPath = 'dashboard.php';
        } else {
            $redirectPath = 'views/dashboard.php';
        }
        
        return [
            'success' => true,
            'message' => 'Login successful!',
            'redirect' => $redirectPath
        ];
    }

    public static function logout() {
        self::initSession();
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }

    public static function isLoggedIn() {
        self::initSession();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function getCurrentUser() {
        self::initSession();
        
        if (self::isLoggedIn()) {
            return [
                'user_id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'role_id' => $_SESSION['role_id'],
            ];
        }
        
        return null;
    }


    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/views/login.php');
            exit();
        }
    }
    

    public static function requireRole($role_id) {
        self::requireAuth();
        
        $user = self::getCurrentUser();
        if ($user['role_id'] != $role_id) {
            header('Location: ' . BASE_URL . '/views/dashboard.php');
            exit();
        }
    }

    public static function hasRole($role_id) {
        if (!self::isLoggedIn()) {
            return false;
        }
        
        $user = self::getCurrentUser();
        return $user['role_id'] == $role_id;
    }
}
?>
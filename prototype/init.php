<?php


if (defined('BOOTSTRAP_LOADED')) {
    return;
}


$dir = __DIR__;
$maxLevels = 5;

for ($i = 0; $i < $maxLevels; $i++) {
    $bootstrapPath = $dir . '/config/bootstrap.php';
    
    if (file_exists($bootstrapPath)) {
        require_once $bootstrapPath;
        define('BOOTSTRAP_LOADED', true);
        break;
    }
    
    $dir = dirname($dir);
}


if (!defined('BOOTSTRAP_LOADED')) {
    die('Error: Could not locate config/bootstrap.php');
}


if (isset($_GET['logout']) || isset($_POST['logout'])) {
    
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    $redirectUrl = (defined('BASE_URL') && BASE_URL !== '') ? BASE_URL . '/index.php' : '/views/login.php';
    
    header('Location: ' . $redirectUrl);
    exit();
}



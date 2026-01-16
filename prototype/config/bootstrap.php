<?php


define('BASE_PATH', dirname(__DIR__));           
// define('BASE_URL', '');                          

if (php_sapi_name() === 'cli') {
    // CLI mode
    define('BASE_URL', '');
} else {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    
    // Get the real file system path to this bootstrap.php file
    $bootstrapPath = str_replace('\\', '/', realpath(__FILE__));
    $documentRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    
    // Calculate relative path from document root to this file
    $relativePath = str_replace($documentRoot, '', $bootstrapPath);
    
    // Remove /config/bootstrap.php to get the project root URL path
    $projectPath = str_replace('/config/bootstrap.php', '', $relativePath);
    
    // Build the complete base URL
    $baseUrl = $protocol . $host . $projectPath;
    
    define('BASE_URL', $baseUrl);
}
define('CONFIG_PATH', BASE_PATH . '/config');
define('CONTROLLERS_PATH', BASE_PATH . '/controllers');
define('MODELS_PATH', BASE_PATH . '/models');
define('VIEWS_PATH', BASE_PATH . '/views');
define('INCLUDES_PATH', BASE_PATH . '/includes');


spl_autoload_register(function ($class) {
    $directories = [
        CONTROLLERS_PATH,
        MODELS_PATH,
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});


require_once CONFIG_PATH . '/database.php';
require_once INCLUDES_PATH . '/GradeHelper.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


error_reporting(E_ALL);
ini_set('display_errors', 1);
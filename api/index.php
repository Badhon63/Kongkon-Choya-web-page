<?php
// Set working directory to project root
$rootDir = dirname(__DIR__);
chdir($rootDir);

// Extract path from request URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$uriPath = parse_url($requestUri, PHP_URL_PATH);

// Normalize path
$file = ltrim($uriPath, '/');
if ($file === '' || $file === '/') {
    $file = 'index.php';
}

// Support extensionless URLs (e.g. /about -> about.php)
if (!pathinfo($file, PATHINFO_EXTENSION) && file_exists($rootDir . '/' . $file . '.php')) {
    $file .= '.php';
}

$targetFile = realpath($rootDir . '/' . $file);
$realRootDir = realpath($rootDir);

// Ensure target file exists, is inside root directory, and is a PHP file
if ($targetFile && strpos($targetFile, $realRootDir) === 0 && is_file($targetFile) && pathinfo($targetFile, PATHINFO_EXTENSION) === 'php') {
    require $targetFile;
} else {
    // Fallback to index.php if available, otherwise return 404
    if (file_exists($rootDir . '/index.php')) {
        require $rootDir . '/index.php';
    } else {
        http_response_code(404);
        echo '404 - Page Not Found';
    }
}

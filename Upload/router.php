<?php
// Custom router for PHP development server

$request_uri = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($request_uri);
$path = $parsed_url['path'];

// Handle admin routes
if (preg_match('#^/admin/#', $path)) {
    // Handle admin public assets
    if (preg_match('#^/admin/public/(.+)$#', $path, $matches)) {
        $file_path = __DIR__ . '/admin/public/' . $matches[1];
        if (file_exists($file_path) && is_file($file_path)) {
            // Set appropriate content type
            $extension = pathinfo($file_path, PATHINFO_EXTENSION);
            $content_types = [
                'css' => 'text/css',
                'js' => 'application/javascript',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject'
            ];
            
            if (isset($content_types[$extension])) {
                header('Content-Type: ' . $content_types[$extension]);
            }
            
            readfile($file_path);
            return true;
        }
    }
    
    // All other admin requests go to admin/index.php
    $_SERVER['SCRIPT_NAME'] = '/admin/index.php';
    include __DIR__ . '/admin/index.php';
    return true;
}

// Handle main site public assets
if (preg_match('#^/public/(.+)$#', $path, $matches)) {
    $file_path = __DIR__ . '/public/' . $matches[1];
    if (file_exists($file_path) && is_file($file_path)) {
        // Set appropriate content type
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);
        $content_types = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject'
        ];
        
        if (isset($content_types[$extension])) {
            header('Content-Type: ' . $content_types[$extension]);
        }
        
        readfile($file_path);
        return true;
    }
}

// Handle physical files
if (file_exists(__DIR__ . $path) && is_file(__DIR__ . $path)) {
    return false; // Let PHP serve the file
}

// All other requests go to main index.php
include __DIR__ . '/index.php';
return true;
?>
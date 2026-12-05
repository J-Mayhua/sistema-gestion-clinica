<?php
$root = realpath(__DIR__ . '/..');
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = $path === '/' ? '/index.php' : $path;
$file = realpath($root . $path);

if (!$file || strpos($file, $root) !== 0 || !is_file($file)) {
    http_response_code(404);
    exit('No encontrado');
}

$rel = str_replace('\\', '/', substr($file, strlen($root)));

foreach (['/config/', '/models/', '/controllers/', '/database/', '/api/'] as $b) {
    if (strpos($rel, $b) === 0) {
        http_response_code(403);
        exit('Prohibido');
    }
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if ($ext === 'php') {
    chdir(dirname($file));
    require $file;
    exit;
}

// Solo se sirven archivos estáticos dentro de /assets/
if (strpos($rel, '/assets/') === 0) {
    $tipos = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png', 'gif' => 'image/gif',
        'webp' => 'image/webp', 'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon', 'mp4' => 'video/mp4',
        'woff' => 'font/woff', 'woff2' => 'font/woff2',
    ];
    if (isset($tipos[$ext])) {
        header('Content-Type: ' . $tipos[$ext]);
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: public, max-age=31536000');
        readfile($file);
        exit;
    }
}

http_response_code(404);
echo 'No encontrado';
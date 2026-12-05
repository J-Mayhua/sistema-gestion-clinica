<?php
$root = realpath(__DIR__ . '/..');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = $path === '/' ? '/index.php' : $path;
$file = realpath($root . $path);

$bloqueado = ['/config/', '/models/', '/controllers/', '/database/', '/api/'];
foreach ($bloqueado as $b) {
    if ($file && str_contains($file, str_replace('/', DIRECTORY_SEPARATOR, $b))) { http_response_code(403); exit('Prohibido'); }
}
if ($file && str_starts_with($file, $root) && str_ends_with($file, '.php')) {
    chdir(dirname($file));
    require $file;
} else {
    http_response_code(404);
    echo 'No encontrado';
}
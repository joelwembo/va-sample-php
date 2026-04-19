<?php
// Simple front controller: routes /health to JSON, everything else to index.html.

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path === '/health' || $path === '/health.php') {
    header('Content-Type: application/json');
    echo json_encode(['message' => 'If you see this, your app is running well!']);
    return;
}

if ($path === '/' || $path === '/index.php') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/index.html');
    return;
}

http_response_code(404);
echo "Not Found";

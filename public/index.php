<?php

header('Content-Type: text/html; charset=utf-8');

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = rtrim($path, '/');

$segments = explode('/', trim($path, '/'));
$page = $segments[0] ?? '';

$pageTitle = match ($page) {
    '', 'index.php', 'demo' => 'TOON Format Demo - LaravelPlus Package',
    'playground' => 'TOON Playground - LaravelPlus Package',
    'converter' => 'TOON Converter - LaravelPlus Package',
    default => 'TOON Format - LaravelPlus Package',
};

require __DIR__ . '/header.php';

$pageFile = match ($page) {
    '', 'index.php', 'demo' => __DIR__ . '/demo.php',
    'playground' => __DIR__ . '/playground.php',
    'converter' => __DIR__ . '/converter.php',
    default => null,
};

if ($pageFile && file_exists($pageFile)) {
    require $pageFile;
} else {
    http_response_code(404);
    echo '<div class="min-h-screen flex items-center justify-center"><div class="text-center"><h1 class="text-4xl font-bold text-white mb-4">404</h1><p class="text-slate-300 mb-6">Page not found</p><a href="/" class="text-laravel-amber hover:text-laravel-red transition-colors">Go to Home</a></div></div>';
}

require __DIR__ . '/footer.php';

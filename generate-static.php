<?php

/**
 * Generate Static HTML Pages from PHP Files
 * 
 * This script directly renders PHP pages and saves them as static HTML
 */

require __DIR__ . '/vendor/autoload.php';

$outputDir = __DIR__ . '/public-static';
$publicDir = __DIR__ . '/public';

// Create output directory if it doesn't exist
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Pages to generate
$pages = [
    '' => 'index.html',
    'demo' => 'demo.html',
    'playground' => 'playground.html',
    'converter' => 'converter.html',
];

echo "Generating static HTML pages...\n\n";

foreach ($pages as $page => $filename) {
    echo "Generating {$filename}...\n";
    
    // Reset environment
    $_SERVER = [];
    $_GET = [];
    $_POST = [];
    $_SERVER['REQUEST_URI'] = '/' . ($page ?: '');
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['HTTP_HOST'] = 'localhost';
    $_SERVER['SERVER_NAME'] = 'localhost';
    
    // Start output buffering
    ob_start();
    
    // Suppress header warnings
    set_error_handler(function($errno, $errstr) {
        if (strpos($errstr, 'Cannot modify header information') !== false) {
            return true;
        }
        return false;
    }, E_WARNING);
    
    try {
        // Change to public directory
        $oldCwd = getcwd();
        chdir($publicDir);
        
        // Include the index router
        include 'index.php';
        
        // Get output
        $html = ob_get_clean();
        
        // Restore directory
        chdir($oldCwd);
        restore_error_handler();
        
        if (!empty($html) && strlen($html) > 100) {
            // Fix relative paths for static files
            $html = str_replace('href="/', 'href="./', $html);
            $html = str_replace('href="demo.php"', 'href="demo.html"', $html);
            $html = str_replace('href="playground.php"', 'href="playground.html"', $html);
            $html = str_replace('href="converter.php"', 'href="converter.html"', $html);
            $html = str_replace('href="/demo"', 'href="demo.html"', $html);
            $html = str_replace('href="/playground"', 'href="playground.html"', $html);
            $html = str_replace('href="/converter"', 'href="converter.html"', $html);
            $html = str_replace('href="/"', 'href="index.html"', $html);
            $html = str_replace('action="?', 'action="', $html);
            $html = str_replace('fetch(\'?', 'fetch(\'', $html);
            $html = str_replace('fetch("?', 'fetch("', $html);
            
            // Save to file
            $filepath = $outputDir . '/' . $filename;
            file_put_contents($filepath, $html);
            
            $size = number_format(filesize($filepath) / 1024, 2);
            echo "   Saved: {$filename} ({$size} KB)\n";
        } else {
            echo "   Error: Empty or invalid output\n";
        }
        
    } catch (Throwable $e) {
        ob_end_clean();
        restore_error_handler();
        if (isset($oldCwd)) {
            chdir($oldCwd);
        }
        echo "   Error: " . $e->getMessage() . "\n";
    }
}

echo "\nStatic HTML generation complete!\n";
echo "Output directory: {$outputDir}\n";
echo "\nNote: These are static HTML files. Interactive features (AJAX) will not work.\n";
echo "   For full functionality, use the PHP version.\n";

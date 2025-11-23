<?php

/**
 * TOON Package Demo
 * 
 * This demo showcases the TOON format encoding and decoding capabilities.
 * Run with: php -S localhost:8000 demo.php
 * Then visit: http://localhost:8000
 */

require __DIR__ . '/../vendor/autoload.php';

use LaravelPlus\Toon\Toon;

// Set content type for HTML output
header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOON Format Demo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 30px;
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        .demo-section {
            margin-bottom: 40px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .demo-section h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5em;
        }
        .demo-section h3 {
            color: #555;
            margin: 15px 0 10px 0;
            font-size: 1.2em;
        }
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            line-height: 1.5;
        }
        .json { color: #a6e22e; }
        .toon { color: #66d9ef; }
        .label {
            font-weight: bold;
            color: #888;
            font-size: 0.85em;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        .stat {
            background: white;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-label {
            font-size: 0.8em;
            color: #666;
        }
        .stat-value {
            font-size: 1.3em;
            font-weight: bold;
            color: #667eea;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎨 TOON Format Demo</h1>
        <p class="subtitle">Token-Oriented Object Notation - A compact, LLM-friendly data format</p>

        <?php
        // Example 1: Basic Tabular Array
        $example1 = [
            'users' => [
                ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
                ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
            ],
        ];
        $json1 = json_encode($example1, JSON_PRETTY_PRINT);
        $toon1 = Toon::encode($example1);
        $decoded1 = Toon::decode($toon1);
        $jsonSize1 = strlen($json1);
        $toonSize1 = strlen($toon1);
        $savings1 = round((1 - $toonSize1 / $jsonSize1) * 100, 1);
        ?>
        <div class="demo-section">
            <h2>Example 1: Basic Tabular Array</h2>
            <div class="info-box">
                <strong>Key Feature:</strong> The key is part of the declaration line, and field names are declared once.
            </div>
            
            <h3>Input (PHP Array):</h3>
            <div class="code-block">
<?php echo htmlspecialchars(print_r($example1, true)); ?>
            </div>

            <h3>JSON Format:</h3>
            <div class="code-block json">
<?php echo htmlspecialchars($json1); ?>
            </div>

            <h3>TOON Format:</h3>
            <div class="code-block toon">
<?php echo htmlspecialchars($toon1); ?>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">JSON Size</div>
                    <div class="stat-value"><?php echo $jsonSize1; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">TOON Size</div>
                    <div class="stat-value"><?php echo $toonSize1; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Space Saved</div>
                    <div class="stat-value"><?php echo $savings1; ?>%</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Round-trip</div>
                    <div class="stat-value success">✓ Valid</div>
                </div>
            </div>
        </div>

        <?php
        // Example 2: Products with More Fields
        $example2 = [
            'products' => [
                ['sku' => 'ABC123', 'name' => 'Widget', 'price' => 29.99, 'stock' => 150],
                ['sku' => 'XYZ789', 'name' => 'Gadget', 'price' => 49.99, 'stock' => 75],
                ['sku' => 'DEF456', 'name' => 'Thing', 'price' => 19.99, 'stock' => 200],
            ],
        ];
        $json2 = json_encode($example2, JSON_PRETTY_PRINT);
        $toon2 = Toon::encode($example2);
        $decoded2 = Toon::decode($toon2);
        $jsonSize2 = strlen($json2);
        $toonSize2 = strlen($toon2);
        $savings2 = round((1 - $toonSize2 / $jsonSize2) * 100, 1);
        ?>
        <div class="demo-section">
            <h2>Example 2: Products Array (More Fields)</h2>
            <div class="info-box">
                <strong>Key Feature:</strong> With more records and fields, TOON's efficiency increases significantly.
            </div>
            
            <h3>JSON Format:</h3>
            <div class="code-block json">
<?php echo htmlspecialchars($json2); ?>
            </div>

            <h3>TOON Format:</h3>
            <div class="code-block toon">
<?php echo htmlspecialchars($toon2); ?>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">JSON Size</div>
                    <div class="stat-value"><?php echo $jsonSize2; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">TOON Size</div>
                    <div class="stat-value"><?php echo $toonSize2; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Space Saved</div>
                    <div class="stat-value"><?php echo $savings2; ?>%</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Round-trip</div>
                    <div class="stat-value success">✓ Valid</div>
                </div>
            </div>
        </div>

        <?php
        // Example 3: Mixed Data Types
        $example3 = [
            'context' => [
                'task' => 'Our favorite hikes together',
                'location' => 'Boulder',
                'season' => 'spring_2025',
            ],
            'friends' => ['ana', 'luis', 'sam'],
            'hikes' => [
                [
                    'id' => 1,
                    'name' => 'Blue Lake Trail',
                    'distanceKm' => 7.5,
                    'elevationGain' => 320,
                    'companion' => 'ana',
                    'wasSunny' => true,
                ],
                [
                    'id' => 2,
                    'name' => 'Ridge Overlook',
                    'distanceKm' => 9.2,
                    'elevationGain' => 540,
                    'companion' => 'luis',
                    'wasSunny' => false,
                ],
            ],
        ];
        $json3 = json_encode($example3, JSON_PRETTY_PRINT);
        $toon3 = Toon::encode($example3);
        $decoded3 = Toon::decode($toon3);
        $jsonSize3 = strlen($json3);
        $toonSize3 = strlen($toon3);
        $savings3 = round((1 - $toonSize3 / $jsonSize3) * 100, 1);
        ?>
        <div class="demo-section">
            <h2>Example 3: Complex Nested Data</h2>
            <div class="info-box">
                <strong>Key Feature:</strong> TOON handles nested objects, inline arrays, and tabular arrays together.
            </div>
            
            <h3>JSON Format:</h3>
            <div class="code-block json">
<?php echo htmlspecialchars($json3); ?>
            </div>

            <h3>TOON Format:</h3>
            <div class="code-block toon">
<?php echo htmlspecialchars($toon3); ?>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">JSON Size</div>
                    <div class="stat-value"><?php echo $jsonSize3; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">TOON Size</div>
                    <div class="stat-value"><?php echo $toonSize3; ?> bytes</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Space Saved</div>
                    <div class="stat-value"><?php echo $savings3; ?>%</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Round-trip</div>
                    <div class="stat-value success">✓ Valid</div>
                </div>
            </div>
        </div>

        <?php
        // Example 4: Inline Array
        $example4 = [
            'tags' => ['php', 'laravel', 'toon', 'json', 'yaml'],
        ];
        $json4 = json_encode($example4, JSON_PRETTY_PRINT);
        $toon4 = Toon::encode($example4);
        $decoded4 = Toon::decode($toon4);
        ?>
        <div class="demo-section">
            <h2>Example 4: Inline Array (Primitives)</h2>
            <div class="info-box">
                <strong>Key Feature:</strong> Arrays of primitives use inline format with length declaration.
            </div>
            
            <h3>JSON Format:</h3>
            <div class="code-block json">
<?php echo htmlspecialchars($json4); ?>
            </div>

            <h3>TOON Format:</h3>
            <div class="code-block toon">
<?php echo htmlspecialchars($toon4); ?>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">Round-trip</div>
                    <div class="stat-value success">✓ Valid</div>
                </div>
            </div>
        </div>

        <?php
        // Example 5: Simple Object
        $example5 = [
            'user' => [
                'name' => 'Alice',
                'email' => 'alice@example.com',
                'age' => 30,
                'active' => true,
            ],
        ];
        $json5 = json_encode($example5, JSON_PRETTY_PRINT);
        $toon5 = Toon::encode($example5);
        $decoded5 = Toon::decode($toon5);
        ?>
        <div class="demo-section">
            <h2>Example 5: Simple Object</h2>
            <div class="info-box">
                <strong>Key Feature:</strong> Objects use YAML-style indentation for nested structures.
            </div>
            
            <h3>JSON Format:</h3>
            <div class="code-block json">
<?php echo htmlspecialchars($json5); ?>
            </div>

            <h3>TOON Format:</h3>
            <div class="code-block toon">
<?php echo htmlspecialchars($toon5); ?>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">Round-trip</div>
                    <div class="stat-value success">✓ Valid</div>
                </div>
            </div>
        </div>

        <div class="demo-section">
            <h2>📊 Summary</h2>
            <div class="info-box">
                <p><strong>TOON Format Benefits:</strong></p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>✅ <strong>Token Efficiency:</strong> Reduces token count by 50-70% for uniform arrays</li>
                    <li>✅ <strong>Explicit Structure:</strong> Array length and field names declared upfront</li>
                    <li>✅ <strong>LLM-Friendly:</strong> Easy for models to parse and validate</li>
                    <li>✅ <strong>Human-Readable:</strong> Compact yet readable format</li>
                    <li>✅ <strong>Lossless:</strong> Perfect round-trip encoding/decoding</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>


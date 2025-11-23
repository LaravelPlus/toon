<?php

require __DIR__ . '/../vendor/autoload.php';

use LaravelPlus\Toon\Toon;
use LaravelPlus\Toon\Converters\YamlConverter;

$examples = [
    [
        'title' => 'Basic Tabular Array',
        'description' => 'The key is part of the declaration line, and field names are declared once.',
        'icon' => '📊',
        'data' => [
            'users' => [
                ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
                ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
            ],
        ],
    ],
    [
        'title' => 'Products Array',
        'description' => 'With more records and fields, TOON\'s efficiency increases significantly.',
        'icon' => '🛍️',
        'data' => [
            'products' => [
                ['sku' => 'ABC123', 'name' => 'Widget', 'price' => 29.99, 'stock' => 150],
                ['sku' => 'XYZ789', 'name' => 'Gadget', 'price' => 49.99, 'stock' => 75],
                ['sku' => 'DEF456', 'name' => 'Thing', 'price' => 19.99, 'stock' => 200],
            ],
        ],
    ],
    [
        'title' => 'Complex Nested Data',
        'description' => 'TOON handles nested objects, inline arrays, and tabular arrays together.',
        'icon' => '🌲',
        'data' => [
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
        ],
    ],
    [
        'title' => 'Inline Array',
        'description' => 'Arrays of primitives use inline format with length declaration.',
        'icon' => '🏷️',
        'data' => [
            'tags' => ['php', 'laravel', 'toon', 'json', 'yaml'],
        ],
    ],
    [
        'title' => 'Simple Object',
        'description' => 'Objects use YAML-style indentation for nested structures.',
        'icon' => '👤',
        'data' => [
            'user' => [
                'name' => 'Alice',
                'email' => 'alice@example.com',
                'age' => 30,
                'active' => true,
            ],
                ],
            ],
        ];

if (!function_exists('processExamples')) {
function processExamples(array $examples): array {
    foreach ($examples as &$example) {
        try {
            $example['json'] = json_encode(
                $example['data'], 
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
            $example['toon'] = Toon::encode($example['data']);
            $example['yaml'] = YamlConverter::toYaml($example['toon']);
            
            $example['decoded'] = Toon::decode($example['toon']);
            
            $example['jsonSize'] = strlen($example['json']);
            $example['toonSize'] = strlen($example['toon']);
            $example['yamlSize'] = strlen($example['yaml']);
            
            $example['savings'] = $example['jsonSize'] > 0 
                ? round((1 - $example['toonSize'] / $example['jsonSize']) * 100, 1) 
                : 0;
            $example['yamlSavings'] = $example['jsonSize'] > 0 
                ? round((1 - $example['yamlSize'] / $example['jsonSize']) * 100, 1) 
                : 0;
            
            $example['isValid'] = $example['data'] === $example['decoded'];
        } catch (\Exception $e) {
            $example['error'] = $e->getMessage();
            $example['json'] = '';
            $example['toon'] = '';
            $example['yaml'] = '';
            $example['jsonSize'] = 0;
            $example['toonSize'] = 0;
            $example['yamlSize'] = 0;
            $example['savings'] = 0;
            $example['yamlSavings'] = 0;
            $example['isValid'] = false;
        }
    }
    unset($example);
    
    return $examples;
}
}

// Process examples
$examples = processExamples($examples);

// Content starts here (header and footer are included by index.php)
?>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <!-- Animated gradient background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-laravel-red/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-laravel-amber/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-laravel-red/10 rounded-full blur-3xl"></div>
        </div>
        
        <!-- Grid pattern overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-8 sm:pt-12 lg:pt-8 pb-12 sm:pb-16 lg:pb-20">
            <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
                <!-- Left Side: Text Content -->
                <div class="fade-in space-y-6 sm:space-y-8">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-white/10 backdrop-blur-xl rounded-full border border-white/20 shadow-lg">
                        <span class="relative flex h-2.5 sm:h-3 w-2.5 sm:w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 sm:h-3 w-2.5 sm:w-3 bg-green-500"></span>
                        </span>
                        <span class="text-xs sm:text-sm font-medium text-white/90">Production Ready</span>
                    </div>
                    
                    <!-- Main Heading -->
                    <div>
                        <h1 class="text-4xl sm:text-6xl lg:text-7xl xl:text-8xl font-black mb-3 sm:mb-4 leading-[1.1]">
                            <span class="block bg-gradient-to-r from-white via-laravel-amber to-laravel-red bg-clip-text text-transparent animate-gradient">
                                TOON
                            </span>
                            <span class="block text-lg sm:text-2xl lg:text-2xl font-bold text-white/90 mt-1 sm:mt-2">
                                LaravelPlus Package
                            </span>
                        </h1>
                        <p class="text-lg sm:text-2xl lg:text-3xl text-white/80 mb-2 font-light">
                            Token-Oriented Object Notation
                        </p>
                        <p class="text-sm sm:text-base lg:text-lg text-white/70 leading-relaxed max-w-xl">
                            The most compact, LLM-friendly data format. Convert between <span class="text-laravel-amber font-semibold">JSON, YAML, XML, CSV, and XLSX</span> effortlessly.
                        </p>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 lg:gap-6 text-white/80">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <div class="text-2xl sm:text-3xl font-black bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">
                                69%
                            </div>
                            <div class="text-[10px] sm:text-xs font-medium">smaller than JSON</div>
                        </div>
                        <div class="h-5 sm:h-6 w-px bg-white/20"></div>
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <div class="text-2xl sm:text-3xl font-black bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                100%
                            </div>
                            <div class="text-[10px] sm:text-xs font-medium">lossless</div>
                        </div>
                        <div class="h-5 sm:h-6 w-px bg-white/20"></div>
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <div class="text-xl sm:text-2xl font-black bg-gradient-to-r from-laravel-amber to-laravel-red bg-clip-text text-transparent">
                                ⚡
                            </div>
                            <div class="text-[10px] sm:text-xs font-medium">Laravel native</div>
                        </div>
                    </div>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 items-stretch sm:items-center">
                        <a href="https://packagist.org/packages/laravelplus/toon" target="_blank" class="group relative px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-laravel-red to-laravel-amber rounded-xl font-bold text-white shadow-2xl hover:shadow-laravel-red/50 transition-all hover:scale-105 overflow-hidden text-center sm:text-left">
                            <span class="relative z-10 flex items-center justify-center sm:justify-start gap-2">
                                <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Install Now
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-laravel-amber to-laravel-red opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </a>
                        <button onclick="navigator.clipboard.writeText('composer require laravelplus/toon')" class="px-4 sm:px-6 py-3 sm:py-4 bg-white/10 backdrop-blur-xl hover:bg-white/20 rounded-xl border border-white/30 transition-all group">
                            <code class="text-xs sm:text-sm font-mono text-white flex items-center justify-center sm:justify-start gap-2">
                                <span class="break-all sm:break-normal">composer require laravelplus/toon</span>
                                <svg class="w-3.5 sm:w-4 h-3.5 sm:h-4 flex-shrink-0 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </code>
                        </button>
                    </div>
                </div>

                <!-- Right Side: Code Comparison -->
                <div class="fade-in mt-8 lg:mt-0">
                    <div class="relative">
                        <!-- Glow effect -->
                        <div class="absolute -inset-1 bg-gradient-to-r from-laravel-red via-laravel-amber to-laravel-red rounded-2xl sm:rounded-3xl blur-xl opacity-30"></div>
                        
                        <div class="relative bg-slate-900/90 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 border border-white/10 shadow-2xl">
                            <!-- Window controls -->
                            <div class="flex items-center justify-between mb-4 sm:mb-6">
                                <div class="flex gap-1.5 sm:gap-2">
                                    <div class="w-2.5 sm:w-3 h-2.5 sm:h-3 bg-red-500 rounded-full shadow-lg"></div>
                                    <div class="w-2.5 sm:w-3 h-2.5 sm:h-3 bg-yellow-500 rounded-full shadow-lg"></div>
                                    <div class="w-2.5 sm:w-3 h-2.5 sm:h-3 bg-green-500 rounded-full shadow-lg"></div>
                                </div>
                                <div class="text-[10px] sm:text-xs text-white/50 font-mono truncate ml-2">format-comparison.toon</div>
                            </div>
                            
                            <!-- Code comparison - all formats visible -->
                            <div class="space-y-3 sm:space-y-4 lg:space-y-5">
                                <!-- JSON Format -->
                                <div>
                                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                                        <div class="flex items-center gap-2 sm:gap-3">
                                            <div class="w-2 sm:w-2.5 h-2 sm:h-2.5 bg-green-500 rounded-full"></div>
                                            <span class="text-xs sm:text-sm font-bold text-white">JSON</span>
                                        </div>
                                        <div class="px-2 sm:px-3 py-0.5 sm:py-1 bg-green-500/20 rounded-full">
                                            <span class="text-[10px] sm:text-xs text-green-400 font-mono font-bold">156 tokens</span>
                                        </div>
                                    </div>
                                    <pre class="bg-black/60 rounded-lg sm:rounded-xl p-3 sm:p-4 text-[10px] sm:text-xs font-mono text-green-400 overflow-x-auto border border-green-500/20 shadow-inner -webkit-overflow-scrolling-touch"><code>{
  "users": [
    {"id": 1, "name": "Alice", "role": "admin"},
    {"id": 2, "name": "Bob", "role": "user"}
  ]
}</code></pre>
                                </div>

                                <!-- YAML Format -->
                                <div>
                                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                                        <div class="flex items-center gap-2 sm:gap-3">
                                            <div class="w-2 sm:w-2.5 h-2 sm:h-2.5 bg-amber-500 rounded-full"></div>
                                            <span class="text-xs sm:text-sm font-bold text-white">YAML</span>
                                        </div>
                                        <div class="px-2 sm:px-3 py-0.5 sm:py-1 bg-amber-500/20 rounded-full">
                                            <span class="text-[10px] sm:text-xs text-amber-400 font-mono font-bold">98 tokens</span>
                                        </div>
                                    </div>
                                    <pre class="bg-black/60 rounded-lg sm:rounded-xl p-3 sm:p-4 text-[10px] sm:text-xs font-mono text-amber-400 overflow-x-auto border border-amber-500/20 shadow-inner -webkit-overflow-scrolling-touch"><code>users:
  - id: 1
    name: Alice
    role: admin
  - id: 2
    name: Bob
    role: user</code></pre>
                                </div>

                                <!-- TOON Format -->
                                <div>
                                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                                        <div class="flex items-center gap-2 sm:gap-3">
                                            <div class="w-2 sm:w-2.5 h-2 sm:h-2.5 bg-blue-500 rounded-full"></div>
                                            <span class="text-xs sm:text-sm font-bold text-white">TOON</span>
                                        </div>
                                        <div class="px-2 sm:px-3 py-0.5 sm:py-1 bg-blue-500/20 rounded-full">
                                            <span class="text-[10px] sm:text-xs text-blue-400 font-mono font-bold">48 tokens</span>
                                        </div>
                                    </div>
                                    <pre class="bg-black/60 rounded-lg sm:rounded-xl p-3 sm:p-4 text-[10px] sm:text-xs font-mono text-blue-400 overflow-x-auto border border-blue-500/20 shadow-inner -webkit-overflow-scrolling-touch"><code>users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user</code></pre>
                                </div>
            </div>
            
                            <!-- Savings indicator -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section id="features" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-slate-800 to-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-12 lg:mb-16">
                <div class="inline-flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-laravel-red to-laravel-amber rounded-xl sm:rounded-2xl mb-3 sm:mb-4">
                    <span class="text-2xl sm:text-3xl">✨</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-3 sm:mb-4">Why LaravelPlus TOON?</h2>
                <p class="text-base sm:text-lg lg:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed px-4">
                    Built specifically for Laravel developers who need efficient data encoding for LLM applications
                </p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-laravel-red/10 to-laravel-amber/10 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">⚡</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">Eloquent Integration</h3>
                    <p class="text-sm sm:text-base text-slate-300">Convert Eloquent models and collections directly to TOON format with relationship support.</p>
                </div>
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-blue-900/30 to-cyan-900/30 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">🔍</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">Query Builder Support</h3>
                    <p class="text-sm sm:text-base text-slate-300">Convert Query Builder results with chunked processing for large datasets.</p>
                </div>
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-laravel-red/30 to-laravel-amber/30 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">🤖</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">LLM Optimized</h3>
                    <p class="text-sm sm:text-base text-slate-300">Built-in prompt builder and validation for seamless LLM integration.</p>
                </div>
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-green-900/30 to-emerald-900/30 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">🔄</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">Format Converters</h3>
                    <p class="text-sm sm:text-base text-slate-300">Convert between TOON, JSON, YAML, XML, CSV, and XLSX formats effortlessly.</p>
                </div>
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-amber-900/30 to-orange-900/30 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">✅</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">Validation</h3>
                    <p class="text-sm sm:text-base text-slate-300">Built-in validation for array lengths and field counts to ensure data integrity.</p>
                </div>
                <div class="p-4 sm:p-5 lg:p-6 bg-gradient-to-br from-blue-900/30 to-cyan-900/30 rounded-xl border border-slate-700 card-hover">
                    <div class="text-2xl sm:text-3xl mb-2 sm:mb-3">🎯</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-1.5 sm:mb-2">Repository Pattern</h3>
                    <p class="text-sm sm:text-base text-slate-300">Follows Laravel best practices with clean architecture and SOLID principles.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content: Split Layout -->
    <section id="examples" class="py-12 sm:py-16 lg:py-20 bg-slate-900">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 lg:mb-12">
                <h2 class="text-3xl sm:text-4xl font-black text-white mb-2 sm:mb-3">Live Examples</h2>
                <p class="text-base sm:text-lg text-slate-300">See TOON format in action with real-world examples</p>
            </div>
            <div class="grid lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
                <!-- Left Side: Explanation -->
                <div class="sticky-sidebar order-2 lg:order-1 w-full max-w-full overflow-hidden">
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-5 md:p-6 lg:p-8 border border-slate-700 w-full max-w-full overflow-hidden">
                        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4 sm:mb-6">Understanding TOON</h2>
                        
                        <div class="space-y-4 sm:space-y-5 lg:space-y-6">
                            <div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3 flex items-center gap-2">
                                    <span class="text-xl sm:text-2xl">📝</span>
                                    What is TOON?
                                </h3>
                                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                                    TOON (Token-Oriented Object Notation) is a compact data format that combines YAML's indentation-based structure with CSV-style tabular layouts. It's specifically designed to minimize token usage for LLM applications while maintaining human readability.
                                </p>
            </div>
            
                            <div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3 flex items-center gap-2">
                                    <span class="text-xl sm:text-2xl">🎯</span>
                                    Key Features
                                </h3>
                                <ul class="space-y-1.5 sm:space-y-2 text-sm sm:text-base text-slate-300">
                                    <li class="flex items-start gap-2">
                                        <span class="text-green-400 mt-0.5 sm:mt-1 flex-shrink-0">✓</span>
                                        <span><strong>Tabular Arrays:</strong> Declare fields once, stream data compactly</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-green-400 mt-0.5 sm:mt-1 flex-shrink-0">✓</span>
                                        <span><strong>Array Length:</strong> Explicit [N] declarations for validation</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-green-400 mt-0.5 sm:mt-1 flex-shrink-0">✓</span>
                                        <span><strong>Field Names:</strong> Declared once in {field1,field2} format</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-green-400 mt-0.5 sm:mt-1 flex-shrink-0">✓</span>
                                        <span><strong>Comma-Separated:</strong> Compact row format like CSV</span>
                                    </li>
                                </ul>
            </div>

                            <div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3 flex items-center gap-2">
                                    <span class="text-xl sm:text-2xl">💡</span>
                                    Format Comparison
                                </h3>
                                <div class="space-y-2 sm:space-y-3">
                                    <div>
                                        <p class="text-[10px] sm:text-xs font-semibold text-slate-400 mb-1">JSON (Verbose):</p>
                                        <div class="bg-slate-900 rounded-lg p-2 sm:p-3 text-[10px] sm:text-xs border border-slate-700 overflow-x-auto">
                                            <pre class="text-green-400"><code>{
  "users": [
    {"id": 1, "name": "Alice"},
    {"id": 2, "name": "Bob"}
  ]
}</code></pre>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-[10px] sm:text-xs font-semibold text-slate-400 mb-1">YAML (Better):</p>
                                        <div class="bg-slate-900 rounded-lg p-2 sm:p-3 text-[10px] sm:text-xs border border-slate-700 overflow-x-auto">
                                            <pre class="text-amber-400"><code>users:
  - id: 1
    name: Alice
  - id: 2
    name: Bob</code></pre>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-[10px] sm:text-xs font-semibold text-slate-400 mb-1">TOON (Best):</p>
                                        <div class="bg-slate-900 rounded-lg p-2 sm:p-3 text-[10px] sm:text-xs border border-slate-700 overflow-x-auto">
                                            <pre class="text-blue-400"><code>users[2]{id,name}:
  1,Alice
  2,Bob</code></pre>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-400 mt-2 sm:mt-3">
                                    The <code class="bg-slate-700 px-1 rounded text-slate-200">[2]</code> declares array length, <code class="bg-slate-700 px-1 rounded text-slate-200">{id,name,role}</code> declares fields once, and each row is compact comma-separated values.
                                </p>
            </div>

                            <div>
                                <h3 class="text-lg sm:text-xl font-semibold text-white mb-2 sm:mb-3 flex items-center gap-2">
                                    <span class="text-xl sm:text-2xl">🚀</span>
                                    LaravelPlus Features
                                </h3>
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="p-3 sm:p-4 bg-laravel-red/10 rounded-lg border-l-4 border-laravel-red">
                                        <h4 class="text-sm sm:text-base font-semibold text-white mb-1">Eloquent Support</h4>
                                        <p class="text-xs sm:text-sm text-slate-300">Convert models and collections with eager loading support.</p>
                                    </div>
                                    <div class="p-3 sm:p-4 bg-laravel-amber/10 rounded-lg border-l-4 border-laravel-amber">
                                        <h4 class="text-sm sm:text-base font-semibold text-white mb-1">Prompt Builder</h4>
                                        <p class="text-xs sm:text-sm text-slate-300">Build LLM prompts with system/user messages and TOON data.</p>
                                    </div>
                                    <div class="p-3 sm:p-4 bg-blue-900/30 rounded-lg border-l-4 border-blue-500">
                                        <h4 class="text-sm sm:text-base font-semibold text-white mb-1">Validation</h4>
                                        <p class="text-xs sm:text-sm text-slate-300">Validate array lengths and field counts automatically.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Examples -->
                <div class="space-y-4 sm:space-y-5 lg:space-y-6 order-1 lg:order-2 w-full max-w-full overflow-hidden">
                    <div 
                        v-for="(example, index) in examples" 
                        :key="index" 
                        class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden card-hover fade-in border border-slate-700 w-full max-w-full"
                        :style="{ animationDelay: (index * 0.1) + 's' }"
                    >
                        <!-- Example Header -->
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-3 sm:px-4 md:px-5 lg:px-6 py-3 sm:py-4 md:py-5 border-b border-slate-700">
                            <div class="flex items-center gap-2 sm:gap-3 md:gap-4">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-br from-laravel-red to-laravel-amber rounded-lg sm:rounded-xl flex items-center justify-center text-lg sm:text-xl md:text-2xl shadow-md flex-shrink-0">
                                    {{ example.icon }}
                                </div>
                                <div class="min-w-0 flex-1 overflow-hidden">
                                    <h2 class="text-base sm:text-lg md:text-xl font-bold text-white truncate">{{ example.title }}</h2>
                                    <p class="text-xs sm:text-sm text-slate-300 mt-1 line-clamp-2">{{ example.description }}</p>
                </div>
            </div>
        </div>

                        <!-- Example Content -->
                        <div class="p-3 sm:p-4 md:p-5 lg:p-6 space-y-3 sm:space-y-4 max-w-full overflow-hidden">
                            <!-- JSON Section -->
                            <div class="space-y-1.5 sm:space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <div class="w-1.5 sm:w-2 h-1.5 sm:h-2 bg-green-500 rounded-full flex-shrink-0"></div>
                                        <h3 class="text-xs sm:text-sm font-semibold text-white">JSON</h3>
                                    </div>
                                    <button 
                                        @click="copyToClipboard(example.json, index, 'json')"
                                        class="copy-button px-2 sm:px-3 py-1 sm:py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-[10px] sm:text-xs font-medium rounded-lg transition-all flex items-center gap-1 sm:gap-1.5 flex-shrink-0">
                                        <span v-if="copied[index] === 'json'" class="text-green-400 text-[10px] sm:text-xs">✓</span>
                                        <span v-else class="text-[10px] sm:text-xs">Copy</span>
                                    </button>
                                </div>
                                <pre class="code-block bg-slate-900 text-slate-100 p-2 sm:p-3 md:p-4 rounded-lg overflow-x-auto text-[9px] sm:text-[10px] md:text-xs json border-2 border-slate-700 -webkit-overflow-scrolling-touch max-w-full break-words whitespace-pre-wrap">{{ example.json }}</pre>
            </div>
            
                            <!-- YAML Section -->
                            <div class="space-y-1.5 sm:space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <div class="w-1.5 sm:w-2 h-1.5 sm:h-2 bg-amber-500 rounded-full flex-shrink-0"></div>
                                        <h3 class="text-xs sm:text-sm font-semibold text-white">YAML</h3>
                                    </div>
                                    <button 
                                        @click="copyToClipboard(example.yaml, index, 'yaml')"
                                        class="copy-button px-2 sm:px-3 py-1 sm:py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-[10px] sm:text-xs font-medium rounded-lg transition-all flex items-center gap-1 sm:gap-1.5 flex-shrink-0">
                                        <span v-if="copied[index] === 'yaml'" class="text-green-400 text-[10px] sm:text-xs">✓</span>
                                        <span v-else class="text-[10px] sm:text-xs">Copy</span>
                                    </button>
                                </div>
                                <pre class="code-block bg-slate-900 text-slate-100 p-2 sm:p-3 md:p-4 rounded-lg overflow-x-auto text-[9px] sm:text-[10px] md:text-xs yaml border-2 border-slate-700 -webkit-overflow-scrolling-touch max-w-full break-words whitespace-pre-wrap">{{ example.yaml }}</pre>
            </div>

                            <!-- TOON Section -->
                            <div class="space-y-1.5 sm:space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <div class="w-1.5 sm:w-2 h-1.5 sm:h-2 bg-blue-500 rounded-full flex-shrink-0"></div>
                                        <h3 class="text-xs sm:text-sm font-semibold text-white">TOON</h3>
                                    </div>
                                    <button 
                                        @click="copyToClipboard(example.toon, index, 'toon')"
                                        class="copy-button px-2 sm:px-3 py-1 sm:py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-[10px] sm:text-xs font-medium rounded-lg transition-all flex items-center gap-1 sm:gap-1.5 flex-shrink-0">
                                        <span v-if="copied[index] === 'toon'" class="text-green-400 text-[10px] sm:text-xs">✓</span>
                                        <span v-else class="text-[10px] sm:text-xs">Copy</span>
                                    </button>
                                </div>
                                <pre class="code-block bg-slate-900 text-slate-100 p-2 sm:p-3 md:p-4 rounded-lg overflow-x-auto text-[9px] sm:text-[10px] md:text-xs toon border-2 border-slate-700 -webkit-overflow-scrolling-touch max-w-full break-words whitespace-pre-wrap">{{ example.toon }}</pre>
            </div>

                            <!-- Stats -->
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5 sm:gap-2 md:gap-3 pt-3 sm:pt-4 border-t border-slate-700">
                                <div class="text-center p-1.5 sm:p-2 md:p-3 bg-slate-900 rounded-lg border border-slate-700 min-w-0">
                                    <div class="text-[9px] sm:text-[10px] md:text-xs text-slate-400 mb-0.5 sm:mb-1">JSON</div>
                                    <div class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-laravel-red truncate">{{ example.jsonSize }}</div>
                                </div>
                                <div class="text-center p-1.5 sm:p-2 md:p-3 bg-slate-900 rounded-lg border border-slate-700 min-w-0">
                                    <div class="text-[9px] sm:text-[10px] md:text-xs text-slate-400 mb-0.5 sm:mb-1">YAML</div>
                                    <div class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-amber-400 truncate">{{ example.yamlSize }}</div>
                                </div>
                                <div class="text-center p-1.5 sm:p-2 md:p-3 bg-slate-900 rounded-lg border border-slate-700 min-w-0">
                                    <div class="text-[9px] sm:text-[10px] md:text-xs text-slate-400 mb-0.5 sm:mb-1">TOON</div>
                                    <div class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-laravel-amber truncate">{{ example.toonSize }}</div>
                                </div>
                                <div class="text-center p-1.5 sm:p-2 md:p-3 bg-slate-900 rounded-lg border border-slate-700 min-w-0">
                                    <div class="text-[9px] sm:text-[10px] md:text-xs text-slate-400 mb-0.5 sm:mb-1">Saved</div>
                                    <div class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-green-400 truncate">{{ example.savings }}%</div>
                                </div>
                                <div class="text-center p-1.5 sm:p-2 md:p-3 bg-slate-900 rounded-lg border border-slate-700 min-w-0">
                                    <div class="text-[9px] sm:text-[10px] md:text-xs text-slate-400 mb-0.5 sm:mb-1">Valid</div>
                                    <div class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-green-400">✓</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Usage Examples Section -->
    <section id="usage" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-slate-900 to-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 lg:mb-12">
                <div class="inline-flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-laravel-red to-laravel-amber rounded-xl sm:rounded-2xl mb-3 sm:mb-4">
                    <span class="text-2xl sm:text-3xl">💻</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-3 sm:mb-4">Usage Examples</h2>
                <p class="text-base sm:text-lg lg:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed px-4">
                    Learn how to use the LaravelPlus TOON package in your Laravel applications
                </p>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3 mb-8 sm:mb-10">
                <button onclick="showUsageTab('basic')" id="tab-basic" class="usage-tab active px-4 sm:px-6 py-2 sm:py-3 bg-gradient-to-r from-laravel-red to-laravel-amber text-white rounded-lg font-semibold text-sm sm:text-base transition-all hover:scale-105">
                    Basic Usage
                </button>
                <button onclick="showUsageTab('database')" id="tab-database" class="usage-tab px-4 sm:px-6 py-2 sm:py-3 bg-slate-700 text-slate-300 rounded-lg font-semibold text-sm sm:text-base transition-all hover:bg-slate-600 hover:scale-105">
                    Database
                </button>
                <button onclick="showUsageTab('llm')" id="tab-llm" class="usage-tab px-4 sm:px-6 py-2 sm:py-3 bg-slate-700 text-slate-300 rounded-lg font-semibold text-sm sm:text-base transition-all hover:bg-slate-600 hover:scale-105">
                    LLM Integration
                </button>
                <button onclick="showUsageTab('conversion')" id="tab-conversion" class="usage-tab px-4 sm:px-6 py-2 sm:py-3 bg-slate-700 text-slate-300 rounded-lg font-semibold text-sm sm:text-base transition-all hover:bg-slate-600 hover:scale-105">
                    Format Conversion
                </button>
                <button onclick="showUsageTab('advanced')" id="tab-advanced" class="usage-tab px-4 sm:px-6 py-2 sm:py-3 bg-slate-700 text-slate-300 rounded-lg font-semibold text-sm sm:text-base transition-all hover:bg-slate-600 hover:scale-105">
                    Advanced
                </button>
            </div>

            <!-- Basic Usage Tab -->
            <div id="usage-basic" class="usage-content">
                <div class="space-y-6 sm:space-y-8">
                    <!-- Example 1: Using Facade -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔷</span>
                                Using the Facade
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Encode and decode data using the Toon facade</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('basic-facade-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="basic-facade-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="basic-facade-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ],
];

// Encode to TOON format
$toon = Toon::encode($data);

// Decode back to array
$decoded = Toon::decode($toon);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('basic-facade-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="basic-facade-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="basic-facade-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 2: Using Helper Function -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔧</span>
                                Using Helper Function
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Fluent interface with the global toon() helper function</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('basic-helper-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="basic-helper-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="basic-helper-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>// Fluent interface - pass data to toon()
$toon = toon($data)->encode();

// Or encode directly
$toon = toon()->encode($data);

// Decode
$decoded = toon($toon)->decode();

// Or decode directly
$decoded = toon()->decode($toon);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('basic-helper-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="basic-helper-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="basic-helper-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Database Tab -->
            <div id="usage-database" class="usage-content hidden">
                <div class="space-y-6 sm:space-y-8">
                    <!-- Example 1: Eloquent Model -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📦</span>
                                Eloquent Models
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert Eloquent models and collections to TOON format</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('db-eloquent-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-eloquent-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-eloquent-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;
use App\Models\User;

// Single model
$user = User::find(1);
$toon = Toon::fromEloquent($user);

// With relationships
$toon = Toon::fromEloquent($user, ['posts', 'comments']);

// Collection
$users = User::all();
$toon = Toon::fromEloquentCollection($users);

// Collection with relationships
$toon = Toon::fromEloquentCollection($users, ['profile']);

// Using helper function
$toon = toon($user)->fromEloquent();
$toon = toon($users)->fromEloquentCollection(['profile']);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('db-eloquent-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-eloquent-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-eloquent-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>user:
  id: 1
  name: Alice
  email: alice@example.com
  created_at: 2024-01-01 00:00:00</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 2: Query Builder -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔍</span>
                                Query Builder
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert Query Builder results with chunked processing</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('db-query-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-query-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-query-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

// Basic query
$toon = Toon::fromQueryBuilder(
    User::query()->where('active', true)
);

// With specific columns
$toon = Toon::fromQueryBuilder(
    User::query(),
    ['id', 'name', 'email']
);

// Chunked processing for large datasets
$chunks = [];
foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 1000
) as $chunkToon) {
    $chunks[] = $chunkToon;
}

// Process chunks using array_map
$processed = array_map(
    fn($chunk) => [
        'toon' => $chunk,
        'count' => count(Toon::decode($chunk)[array_key_first(Toon::decode($chunk))] ?? []),
    ],
    $chunks
);

// Aggregate using array_reduce
$total = array_reduce(
    $processed,
    fn($carry, $chunk) => $carry + $chunk['count'],
    0
);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('db-query-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-query-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-query-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[2]{email,id,name}:
  alice@example.com,1,Alice
  bob@example.com,2,Bob</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 3: Collections -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📚</span>
                                Laravel Collections
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert Laravel Collections to TOON format</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('db-collection-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-collection-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-collection-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;
use Illuminate\Support\Collection;

$collection = collect([
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2, 'name' => 'Bob'],
]);

$toon = Toon::fromCollection($collection);

// Using helper function
$toon = toon($collection)->fromCollection();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('db-collection-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="db-collection-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="db-collection-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>items[2]{id,name}:
  1,Alice
  2,Bob</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LLM Integration Tab -->
            <div id="usage-llm" class="usage-content hidden">
                <div class="space-y-6 sm:space-y-8">
                    <!-- Example 1: LLM Encoding -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🤖</span>
                                Encoding for LLM
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Encode data specifically optimized for LLM prompts</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('llm-encode-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-encode-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-encode-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'score' => 95],
        ['id' => 2, 'name' => 'Bob', 'score' => 87],
    ],
];

// Encode with validation metadata
$toon = Toon::forLlm($data);

// Using helper function
$toon = toon($data)->forLlm();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('llm-encode-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-encode-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-encode-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[2]{id,name,score}:
  1,Alice,95
  2,Bob,87</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 2: Prompt Builder -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📝</span>
                                Prompt Builder
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Build LLM prompts with system/user messages and TOON data</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('llm-prompt-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-prompt-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-prompt-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Custom prompt
$prompt = Toon::prompt()
    ->system('You are a data analyst.')
    ->user('Analyze the user data and identify trends.')
    ->withData([
        'users' => User::all()->toArray(),
    ])
    ->build();

// Pre-built prompt types
$analysisPrompt = Toon::prompt()->forAnalysis(
    'What trends do you see in the data?',
    ['users' => User::all()->toArray()]
);

$transformationPrompt = Toon::prompt()->forTransformation(
    'Convert all names to uppercase',
    ['users' => User::all()->toArray()]
);

$extractionPrompt = Toon::prompt()->forExtraction(
    'Extract all email addresses',
    ['users' => User::all()->toArray()]
);

// Build multiple prompts using array_map
$promptConfigs = [
    ['type' => 'analysis', 'question' => 'What trends do you see?'],
    ['type' => 'transformation', 'instruction' => 'Convert names to uppercase'],
    ['type' => 'extraction', 'question' => 'Extract all emails'],
];

$data = ['users' => User::all()->toArray()];

$prompts = array_map(
    fn($config) => match ($config['type']) {
        'analysis' => Toon::prompt()->forAnalysis($config['question'], $data),
        'transformation' => Toon::prompt()->forTransformation($config['instruction'], $data),
        'extraction' => Toon::prompt()->forExtraction($config['question'], $data),
        default => null,
    },
    $promptConfigs
);

// Filter out null values
$validPrompts = array_filter($prompts, fn($p) => $p !== null);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('llm-prompt-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-prompt-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-prompt-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>System: You are a data analyst.

User: Analyze the user data and identify trends.

Data:
users[1]{id,name}:
  1,Alice</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 3: Validation -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">✅</span>
                                Validation
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Validate TOON strings and decode LLM responses with validation</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('llm-validation-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-validation-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-validation-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Validate TOON string
$validation = Toon::validate($toon);
if ($validation['valid']) {
    // Use the TOON string
} else {
    // Process errors using array_map
    array_map(fn($error) => error_log($error), $validation['errors']);
}

// Decode with validation
$llmResponse = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $data = $result['data'];
} else {
    // Process errors using array_map
    $formattedErrors = array_map(
        fn($error) => "Error: {$error}\n",
        $result['errors']
    );
    echo implode('', $formattedErrors);
}

// Validate multiple responses using array_map
$responses = [
    "users[2]{id,name}:\n  1,Alice\n  2,Bob",
    "products[1]{id,name}:\n  1,Widget",
];

$validated = array_map(
    fn($response) => Toon::fromLlmWithValidation($response),
    $responses
);

// Filter valid responses using array_filter
$validData = array_filter(
    $validated,
    fn($result) => $result['valid']
);

// Extract data using array_map
$extracted = array_map(
    fn($result) => $result['data'],
    $validData
);

// Using helper function
$validation = toon($toon)->validate();
$result = toon($llmResponse)->fromLlmWithValidation();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('llm-validation-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="llm-validation-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="llm-validation-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>Valid: true</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Format Conversion Tab -->
            <div id="usage-conversion" class="usage-content hidden">
                <div class="space-y-6 sm:space-y-8">
                    <!-- Example 1: JSON Conversion -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔄</span>
                                JSON Conversion
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert between TOON and JSON formats</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('conv-json-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-json-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-json-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Encode to TOON
$toon = Toon::encode($data);

// Convert TOON to JSON
$json = Toon::toJson($toon);

// Convert JSON back to TOON
$toonFromJson = Toon::fromJson($json);

// Using helper function
$json = toon($toon)->toJson();
$toon = toon($json)->fromJson();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('conv-json-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-json-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-json-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>{
  "users": [
    {
      "id": 1,
      "name": "Alice"
    }
  ]
}</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 2: XML Conversion -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📄</span>
                                XML Conversion
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert between TOON and XML formats</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('conv-xml-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-xml-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-xml-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Convert TOON to XML
$xml = Toon::toXml($toon, rootElement: 'data');

// Convert XML back to TOON
$toonFromXml = Toon::fromXml($xml);

// Using helper function
$xml = toon($toon)->toXml(rootElement: 'data');
$toon = toon($xml)->fromXml();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('conv-xml-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-xml-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-xml-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code><?php echo '<' . '?xml version="1.0" encoding="UTF-8"?>'; ?>
<data>
  <users>
    <id>1</id>
    <name>Alice</name>
  </users>
</data></code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 3: YAML Conversion -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📋</span>
                                YAML Conversion
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert between TOON and YAML formats</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('conv-yaml-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-yaml-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-yaml-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Convert TOON to YAML
$yaml = Toon::toYaml($toon, inline: 2, indent: 2);

// Convert YAML back to TOON
$toonFromYaml = Toon::fromYaml($yaml);

// Using helper function
$yaml = toon($toon)->toYaml();
$toon = toon($yaml)->fromYaml();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('conv-yaml-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-yaml-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-yaml-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users:
  - id: 1
    name: Alice</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 4: CSV Conversion -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📊</span>
                                CSV Conversion
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert between TOON and CSV formats</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('conv-csv-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-csv-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-csv-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Convert TOON to CSV
$csv = Toon::toCsv($toon, delimiter: ',', includeHeaders: true);

// Convert CSV back to TOON
$toonFromCsv = Toon::fromCsv($csv);

// Custom CSV options
$csv = Toon::toCsv($toon, delimiter: ';', enclosure: "'", includeHeaders: false);

// Using helper function
$csv = toon($toon)->toCsv();
$toon = toon($csv)->fromCsv();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('conv-csv-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-csv-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-csv-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>id,name,role
1,Alice,admin</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 5: XLSX Conversion -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📗</span>
                                XLSX Conversion
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Convert between TOON and Excel (XLSX) formats</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('conv-xlsx-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-xlsx-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-xlsx-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Convert TOON to XLSX (returns base64 encoded string)
$xlsxBase64 = Toon::toXlsx($toon, includeHeaders: true, sheetName: 'Users');

// Save to file
file_put_contents('users.xlsx', base64_decode($xlsxBase64));

// Convert XLSX file back to TOON
$toonFromXlsx = Toon::fromXlsx('users.xlsx', sheetName: 'Users');

// Or use base64 encoded content
$toonFromXlsx = Toon::fromXlsx($xlsxBase64);

// Using helper function
$xlsx = toon($toon)->toXlsx(sheetName: 'Data');
$toon = toon('file.xlsx')->fromXlsx();</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('conv-xlsx-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="conv-xlsx-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="conv-xlsx-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>Base64 encoded XLSX file (Excel format)
Contains: Users sheet with id, name columns</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Tab -->
            <div id="usage-advanced" class="usage-content hidden">
                <div class="space-y-6 sm:space-y-8">
                    <!-- Example 1: Complex Nested Data -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🌳</span>
                                Complex Nested Data
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Process complex nested structures using array functions</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-complex-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-complex-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-complex-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Complex nested data structure
$data = [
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

// Transform data using array methods
$transformed = [
    'summary' => [
        'totalHikes' => count($data['hikes']),
        'totalDistance' => array_reduce(
            $data['hikes'],
            fn($carry, $hike) => $carry + $hike['distanceKm'],
            0
        ),
        'averageElevation' => array_reduce(
            $data['hikes'],
            fn($carry, $hike) => $carry + $hike['elevationGain'],
            0
        ) / count($data['hikes']),
    ],
    'hikes' => array_map(
        fn($hike) => [
            'name' => $hike['name'],
            'difficulty' => $hike['elevationGain'] > 400 ? 'hard' : 'moderate',
            'companion' => $hike['companion'],
        ],
        $data['hikes']
    ),
    'sunnyHikes' => array_filter(
        $data['hikes'],
        fn($hike) => $hike['wasSunny']
    ),
];

$toon = Toon::encode($transformed);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-complex-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-complex-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-complex-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>summary:
  totalHikes: 2
  totalDistance: 16.7
  averageElevation: 430.0
hikes[2]{companion,difficulty,name}:
  moderate,ana,Blue Lake Trail
  hard,luis,Ridge Overlook
sunnyHikes[1]{companion,distanceKm,elevationGain,id,name,wasSunny}:
  320,7.5,1,Blue Lake Trail,ana,true</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 2: Batch Processing with Array Methods -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">⚡</span>
                                Batch Processing
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Process multiple datasets efficiently using array functions</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-batch-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-batch-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-batch-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

// Process multiple models using array methods
$models = [
    'users' => User::where('active', true)->get(),
    'products' => Product::where('in_stock', true)->get(),
    'orders' => Order::where('status', 'completed')->get(),
];

// Convert all to TOON using array_map (no foreach!)
$toonData = array_map(
    fn($collection) => Toon::fromEloquentCollection($collection),
    $models
);

// Or process and combine in one step
$combined = array_reduce(
    array_keys($models),
    fn($carry, $key) => [
        ...$carry,
        $key => Toon::fromEloquentCollection($models[$key]),
    ],
    []
);

// Filter and transform before encoding
$filtered = array_filter(
    $models,
    fn($collection) => $collection->count() > 0
);

$toon = Toon::encode(
    array_map(
        fn($collection, $key) => [
            'type' => $key,
            'count' => $collection->count(),
            'data' => Toon::decode(Toon::fromEloquentCollection($collection)),
        ],
        $filtered,
        array_keys($filtered)
    )
);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-batch-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-batch-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-batch-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>items[1]{count,data,type}:
  2,users[2]{id}:
  1
  2,users</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 3: Dependency Injection with Interfaces -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔌</span>
                                Dependency Injection with Interfaces
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Use dependency injection with TOON interfaces for better testability</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-di-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-di-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-di-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Contracts\ToonManagerInterface;

class DataExportService
{
    public function __construct(
        private ToonManagerInterface $toon
    ) {}

    public function exportUsers(array $userIds): string
    {
        $users = User::whereIn('id', $userIds)->get();
        
        return $this->toon->fromEloquentCollection($users);
    }

    public function exportMultiple(array $collections): array
    {
        // Use array_map instead of foreach
        return array_map(
            fn($collection) => $this->toon->fromEloquentCollection($collection),
            $collections
        );
    }
}

// In a controller or service
class UserController
{
    public function __construct(
        private DataExportService $exportService
    ) {}

    public function export(Request $request): Response
    {
        $userIds = $request->input('user_ids', []);
        $toon = $this->exportService->exportUsers($userIds);
        
        return response($toon, 200)
            ->header('Content-Type', 'text/plain');
    }
}</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-di-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-di-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-di-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[1]{id,name}:
  1,Alice</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 4: Advanced LLM Workflow -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🤖</span>
                                Advanced LLM Workflow
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Build complex LLM workflows using array functions</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-llm-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-llm-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-llm-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Process multiple datasets for LLM analysis
$datasets = [
    'users' => User::all()->toArray(),
    'orders' => Order::all()->toArray(),
    'products' => Product::all()->toArray(),
];

// Transform and encode all datasets using array_map
$toonDatasets = array_map(
    fn($data) => Toon::forLlm($data),
    $datasets
);

// Build multiple prompts using array_map
$prompts = array_map(
    fn($key, $toon) => Toon::prompt()
        ->system('You are a data analyst.')
        ->user("Analyze the {$key} data and identify key insights.")
        ->withData([$key => Toon::decode($toon)])
        ->build(),
    array_keys($toonDatasets),
    $toonDatasets
);

// Process LLM responses with validation
$llmResponses = [
    "users[2]{id,name}:\n  1,Alice\n  2,Bob",
    "orders[3]{id,amount}:\n  1,99.99\n  2,149.99\n  3,79.99",
];

// Validate and decode all responses using array_map
$validatedData = array_map(
    fn($response) => Toon::fromLlmWithValidation($response),
    $llmResponses
);

// Filter only valid responses
$validResponses = array_filter(
    $validatedData,
    fn($result) => $result['valid']
);

// Extract data from valid responses
$extractedData = array_map(
    fn($result) => $result['data'],
    $validResponses
);

// Combine all valid data
$combined = array_reduce(
    $extractedData,
    fn($carry, $data) => array_merge($carry, $data),
    []
);

$finalToon = Toon::encode($combined);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-llm-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-llm-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-llm-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>users[1]{id,name}:
  1,Alice
orders[1]{amount,id}:
  99.99,1</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 5: Custom Data Transformation Pipeline -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">🔄</span>
                                Data Transformation Pipeline
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Create transformation pipelines using array methods</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-pipeline-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-pipeline-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-pipeline-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

// Raw data from multiple sources
$rawData = [
    'csv' => "id,name,email\n1,Alice,alice@example.com\n2,Bob,bob@example.com",
    'json' => '{"products":[{"id":1,"name":"Widget"},{"id":2,"name":"Gadget"}]}',
    'xml' => '<' . '?xml version="1.0"?><users><user><id>1</id><name>Charlie</name></user></users>',
];

// Transform pipeline using array methods
$transformed = array_reduce(
    array_keys($rawData),
    function ($carry, $format) use ($rawData) {
        $data = match ($format) {
            'csv' => Toon::fromCsv($rawData[$format]),
            'json' => Toon::fromJson($rawData[$format]),
            'xml' => Toon::fromXml($rawData[$format]),
            default => null,
        };
        
        return $data ? [
            ...$carry,
            $format => Toon::decode($data),
        ] : $carry;
    },
    []
);

// Normalize and merge data
$normalized = array_map(
    fn($data, $source) => [
        'source' => $source,
        'records' => array_map(
            fn($record) => array_merge($record, ['source' => $source]),
            is_array($data) && isset($data[array_key_first($data)]) 
                ? $data[array_key_first($data)] 
                : []
        ),
    ],
    $transformed,
    array_keys($transformed)
);

// Filter and aggregate
$aggregated = array_reduce(
    $normalized,
    fn($carry, $item) => [
        ...$carry,
        'records' => array_merge($carry['records'] ?? [], $item['records']),
    ],
    ['sources' => array_keys($transformed)]
);

$finalToon = Toon::encode($aggregated);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-pipeline-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-pipeline-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-pipeline-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>sources[3]: csv,json,xml
records[1]{id,name,source}:
  1,Alice,csv</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 6: Chunked Processing with Array Methods -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📦</span>
                                Chunked Processing
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Process large datasets in chunks using array functions</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-chunk-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-chunk-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-chunk-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

// Process large dataset in chunks
$query = User::query();
$chunkSize = 1000;

// Collect all chunks using array methods
$chunks = [];
foreach (QueryBuilderToonConverter::toToonChunked($query, chunkSize: $chunkSize) as $chunkToon) {
    $chunks[] = $chunkToon;
}

// Process chunks using array_map (no foreach for processing!)
$processedChunks = array_map(
    fn($chunk) => [
        'toon' => $chunk,
        'data' => Toon::decode($chunk),
        'count' => count(Toon::decode($chunk)[array_key_first(Toon::decode($chunk))] ?? []),
    ],
    $chunks
);

// Aggregate statistics using array_reduce
$stats = array_reduce(
    $processedChunks,
    fn($carry, $chunk) => [
        'totalChunks' => ($carry['totalChunks'] ?? 0) + 1,
        'totalRecords' => ($carry['totalRecords'] ?? 0) + $chunk['count'],
        'averageChunkSize' => (($carry['totalRecords'] ?? 0) + $chunk['count']) / (($carry['totalChunks'] ?? 0) + 1),
    ],
    []
);

// Filter chunks by criteria
$largeChunks = array_filter(
    $processedChunks,
    fn($chunk) => $chunk['count'] > 500
);

// Transform large chunks
$transformed = array_map(
    fn($chunk) => Toon::encode([
        'summary' => [
            'recordCount' => $chunk['count'],
            'size' => strlen($chunk['toon']),
        ],
        'sample' => array_slice($chunk['data'][array_key_first($chunk['data'])], 0, 5),
    ]),
    $largeChunks
);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-chunk-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-chunk-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-chunk-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>summary:
  recordCount: 1000
  size: 5000
sample[2]{id}:
  1
  2</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Example 7: Multi-Format Export -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden border border-slate-700 card-hover">
                        <div class="bg-gradient-to-r from-laravel-red/10 to-laravel-amber/10 px-4 sm:px-6 py-4 border-b border-slate-700">
                            <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                <span class="text-2xl">📤</span>
                                Multi-Format Export
                            </h3>
                            <p class="text-sm sm:text-base text-slate-300 mt-2">Export data to multiple formats simultaneously</p>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">PHP Code</h4>
                                    <button onclick="copyCode('adv-export-code')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-export-code-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-export-code" class="code-block bg-slate-900 text-slate-100 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-slate-700"><code>use LaravelPlus\Toon\Facades\Toon;

$data = [
    'users' => User::all()->toArray(),
    'products' => Product::all()->toArray(),
];

// Encode to TOON first
$toon = Toon::encode($data);

// Export to all formats using array_map
$formats = ['json', 'xml', 'yaml', 'csv', 'xlsx'];

$exports = array_reduce(
    $formats,
    function ($carry, $format) use ($toon) {
        $content = match ($format) {
            'json' => Toon::toJson($toon),
            'xml' => Toon::toXml($toon, rootElement: 'data'),
            'yaml' => Toon::toYaml($toon),
            'csv' => Toon::toCsv($toon),
            'xlsx' => Toon::toXlsx($toon, sheetName: 'Export'),
            default => null,
        };
        
        return $content ? [
            ...$carry,
            $format => [
                'content' => $content,
                'size' => strlen($content),
                'mime' => match ($format) {
                    'json' => 'application/json',
                    'xml' => 'application/xml',
                    'yaml' => 'text/yaml',
                    'csv' => 'text/csv',
                    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                },
            ],
        ] : $carry;
    },
    []
);

// Get format statistics
$stats = array_map(
    fn($format, $data) => [
        'format' => $format,
        'size' => $data['size'],
        'efficiency' => round((1 - $data['size'] / $exports['json']['size']) * 100, 1),
    ],
    array_keys($exports),
    $exports
);

// Sort by efficiency
usort($stats, fn($a, $b) => $b['efficiency'] <=> $a['efficiency']);</code></pre>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm sm:text-base font-semibold text-white">Output</h4>
                                    <button onclick="copyCode('adv-export-output')" class="copy-code-btn px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium rounded-lg transition-all">
                                        <span id="adv-export-output-label">Copy</span>
                                    </button>
                                </div>
                                <pre id="adv-export-output" class="code-block bg-slate-900 text-blue-400 p-4 rounded-lg overflow-x-auto text-xs sm:text-sm border-2 border-blue-500/20"><code>Format Statistics:
toon: 48 bytes, 69.2% efficiency
yaml: 98 bytes, 37.2% efficiency
json: 156 bytes, 0.0% efficiency</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Tab switching functionality
        function showUsageTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.usage-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.usage-tab').forEach(btn => {
                btn.classList.remove('bg-gradient-to-r', 'from-laravel-red', 'to-laravel-amber', 'text-white');
                btn.classList.add('bg-slate-700', 'text-slate-300');
            });
            
            // Show selected tab
            document.getElementById('usage-' + tabName).classList.remove('hidden');
            
            // Add active class to selected button
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.remove('bg-slate-700', 'text-slate-300');
            activeBtn.classList.add('bg-gradient-to-r', 'from-laravel-red', 'to-laravel-amber', 'text-white');
        }

        function copyCode(elementId) {
            const element = document.getElementById(elementId);
            const code = element.textContent || element.innerText;
            const labelId = elementId + '-label';
            const label = document.getElementById(labelId);
            
            navigator.clipboard.writeText(code).then(() => {
                if (label) {
                    const originalText = label.textContent;
                    label.textContent = '✓ Copied!';
                    label.classList.add('text-green-400');
                    setTimeout(() => {
                        label.textContent = originalText;
                        label.classList.remove('text-green-400');
                    }, 2000);
                }
            }).catch(err => {
                console.error('Failed to copy:', err);
                const textArea = document.createElement('textarea');
                textArea.value = code;
                textArea.style.position = 'fixed';
                textArea.style.opacity = '0';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    if (label) {
                        const originalText = label.textContent;
                        label.textContent = '✓ Copied!';
                        label.classList.add('text-green-400');
                        setTimeout(() => {
                            label.textContent = originalText;
                            label.classList.remove('text-green-400');
                        }, 2000);
                        document.body.removeChild(textArea);
                    }
                } catch (fallbackErr) {
                    console.error('Fallback copy failed:', fallbackErr);
                    document.body.removeChild(textArea);
                }
            });
        }

        function initVueApp() {
            if (typeof Vue === 'undefined') {
                console.error('Vue.js is not loaded. Retrying...');
                setTimeout(initVueApp, 500);
                return;
            }
            
            try {
                const { createApp } = Vue;
                
                const examplesData = <?php echo json_encode($examples, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
                
                const app = createApp({
                    data() {
                        return {
                            examples: examplesData,
                            copied: {}
                        }
                    },
                    methods: {
                        async copyToClipboard(text, index, type) {
                            try {
                                await navigator.clipboard.writeText(text);
                                this.copied[index] = type;
                                setTimeout(() => {
                                    this.copied[index] = null;
                                }, 2000);
                            } catch (err) {
                                console.error('Failed to copy:', err);
                                const textArea = document.createElement('textarea');
                                textArea.value = text;
                                textArea.style.position = 'fixed';
                                textArea.style.opacity = '0';
                                document.body.appendChild(textArea);
                                textArea.select();
                                try {
                                    document.execCommand('copy');
                                    this.copied[index] = type;
                                    setTimeout(() => {
                                        this.copied[index] = null;
                                    }, 2000);
                                } catch (fallbackErr) {
                                    console.error('Fallback copy failed:', fallbackErr);
                                }
                                document.body.removeChild(textArea);
                            }
                        }
                    }
                });
                
                const appElement = document.getElementById('app');
                if (appElement) {
                    app.mount('#app');
                } else {
                    console.error('App element #app not found');
                }
            } catch (error) {
                console.error('Error initializing Vue:', error);
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initVueApp);
        } else {
            setTimeout(initVueApp, 100);
        }
        
        window.addEventListener('load', function() {
            if (document.getElementById('app') && document.getElementById('app').innerHTML.includes('{{')) {
                console.log('Vue not mounted, retrying...');
                setTimeout(initVueApp, 200);
            }
        });
    </script>

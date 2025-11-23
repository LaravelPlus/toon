<?php

/**
 * TOON Playground
 * 
 * Interactive TOON encoding and decoding playground
 */

require __DIR__ . '/../vendor/autoload.php';

use LaravelPlus\Toon\Toon;

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $_GET['action'];
    
    try {
        switch ($action) {
            case 'encode':
                $toon = Toon::encode($input['data']);
                echo json_encode(['toon' => $toon]);
                exit;
                
            case 'decode':
                $data = Toon::decode($input['toon']);
                echo json_encode(['data' => $data]);
                exit;
        }
    } catch (\Exception $e) {
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
        exit;
        }
}
?>

    <!-- Playground Section -->
    <section class="py-8 sm:py-12 md:py-16 lg:py-20 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 md:mb-12">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-white mb-2 sm:mb-3">TOON Playground</h2>
                <p class="text-sm sm:text-base md:text-lg text-slate-300">Try TOON encoding and decoding interactively</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 md:gap-8">
                <!-- Input Section -->
                <div class="bg-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-700">
                    <h3 class="text-base sm:text-lg md:text-xl font-bold text-white mb-3 sm:mb-4">Input (JSON)</h3>
                            <textarea 
                        id="playground-input"
                        class="w-full h-48 sm:h-56 md:h-64 bg-slate-900 text-slate-100 p-3 sm:p-4 rounded-lg border border-slate-700 font-mono text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-laravel-amber resize-none"
                        placeholder='{"users": [{"id": 1, "name": "Alice"}, {"id": 2, "name": "Bob"}]}'
                            ></textarea>
                                <button 
                        onclick="encodePlayground()"
                        class="mt-3 sm:mt-4 w-full px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-gradient-to-r from-laravel-red to-laravel-amber text-white rounded-lg font-semibold hover:shadow-lg transition-all text-sm sm:text-base">
                        Encode to TOON
                                </button>
                </div>

                <!-- Output Section -->
                <div class="bg-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-700">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <h3 class="text-base sm:text-lg md:text-xl font-bold text-white">Output (TOON)</h3>
                                <button 
                            onclick="copyPlaygroundOutput()"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs sm:text-sm rounded-lg transition-all">
                            Copy
                                </button>
                    </div>
                    <pre id="playground-output" class="w-full h-48 sm:h-56 md:h-64 bg-slate-900 text-blue-400 p-3 sm:p-4 rounded-lg border border-slate-700 font-mono text-xs sm:text-sm overflow-auto whitespace-pre-wrap -webkit-overflow-scrolling-touch"></pre>
                                <button 
                        onclick="decodePlayground()"
                        class="mt-3 sm:mt-4 w-full px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-gradient-to-r from-laravel-amber to-laravel-red text-white rounded-lg font-semibold hover:shadow-lg transition-all text-sm sm:text-base">
                        Decode from TOON
                                </button>
                </div>
            </div>
            
            <div id="playground-error" class="mt-4 hidden p-3 sm:p-4 bg-red-900/30 border border-red-500/50 rounded-lg text-red-400 text-xs sm:text-sm"></div>
        </div>
    </section>

    <script>
        function encodePlayground() {
            const input = document.getElementById('playground-input').value;
            const outputEl = document.getElementById('playground-output');
            const errorEl = document.getElementById('playground-error');
            
            errorEl.classList.add('hidden');
                            
                            try {
                const data = JSON.parse(input);
                fetch('?action=encode', {
                                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({data: data})
                })
                .then(r => r.json())
                .then(result => {
                    if (result.error) {
                        errorEl.textContent = result.error;
                        errorEl.classList.remove('hidden');
                                } else {
                        outputEl.textContent = result.toon;
                                }
                })
                .catch(err => {
                    errorEl.textContent = 'Error: ' + err.message;
                    errorEl.classList.remove('hidden');
                });
            } catch (err) {
                errorEl.textContent = 'Invalid JSON: ' + err.message;
                errorEl.classList.remove('hidden');
                            }
        }
        
        function decodePlayground() {
            const output = document.getElementById('playground-output').textContent;
            const inputEl = document.getElementById('playground-input');
            const errorEl = document.getElementById('playground-error');
            
            errorEl.classList.add('hidden');
            
            if (!output.trim()) {
                errorEl.textContent = 'No TOON data to decode';
                errorEl.classList.remove('hidden');
                return;
            }
            
            fetch('?action=decode', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({toon: output})
            })
            .then(r => r.json())
            .then(result => {
                if (result.error) {
                    errorEl.textContent = result.error;
                    errorEl.classList.remove('hidden');
        } else {
                    inputEl.value = JSON.stringify(result.data, null, 2);
        }
            })
            .catch(err => {
                errorEl.textContent = 'Error: ' + err.message;
                errorEl.classList.remove('hidden');
            });
        }
        
        function copyPlaygroundOutput() {
            const output = document.getElementById('playground-output').textContent;
            navigator.clipboard.writeText(output);
            }
    </script>

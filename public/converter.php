<?php

require __DIR__ . '/../vendor/autoload.php';

use LaravelPlus\Toon\Toon;
use LaravelPlus\Toon\Converters\YamlConverter;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $_GET['action'];
    
    try {
        if ($action === 'convert') {
            $from = $input['from'];
            $to = $input['to'];
            $data = $input['data'];
            
            if ($from === 'json') {
                $parsed = json_decode($data, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new \Exception('Invalid JSON: ' . json_last_error_msg());
                }
            } elseif ($from === 'yaml') {
                $parsed = YamlConverter::yamlToArray($data);
            } elseif ($from === 'toon') {
                $parsed = Toon::decode($data);
            } else {
                throw new \Exception('Unsupported input format');
            }
            
            if ($to === 'json') {
                $output = json_encode($parsed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            } elseif ($to === 'yaml') {
                $toon = Toon::encode($parsed);
                $output = YamlConverter::toYaml($toon);
            } elseif ($to === 'toon') {
                $output = Toon::encode($parsed);
            } else {
                throw new \Exception('Unsupported output format');
            }
            
            echo json_encode(['output' => $output]);
            exit;
        }
    } catch (\Exception $e) {
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}
?>

    <!-- Converter Section -->
    <section class="py-8 sm:py-12 md:py-16 lg:py-20 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 md:mb-12">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-white mb-2 sm:mb-3">Format Converter</h2>
                <p class="text-sm sm:text-base md:text-lg text-slate-300">Convert between JSON, YAML, and TOON formats</p>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <!-- Format Selector -->
                <div class="flex flex-wrap justify-center gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-8">
                    <button 
                        onclick="setConverterFormat('json')"
                        id="converter-btn-json"
                        class="px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-medium transition-all border-2 border-transparent text-sm sm:text-base">
                        JSON
                    </button>
                    <button 
                        onclick="setConverterFormat('yaml')"
                        id="converter-btn-yaml"
                        class="px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-medium transition-all border-2 border-transparent text-sm sm:text-base">
                        YAML
                    </button>
                    <button 
                        onclick="setConverterFormat('toon')"
                        id="converter-btn-toon"
                        class="px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-medium transition-all border-2 border-transparent text-sm sm:text-base">
                        TOON
                    </button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 md:gap-8">
                    <!-- Input -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-700">
                        <div class="flex items-center justify-between mb-3 sm:mb-4">
                            <h3 class="text-base sm:text-lg font-bold text-white">From</h3>
                            <span id="converter-from-format" class="px-2 sm:px-3 py-1 bg-slate-700 text-slate-200 text-[10px] sm:text-xs font-mono rounded">JSON</span>
                        </div>
                        <textarea 
                            id="converter-input"
                            class="w-full h-48 sm:h-56 md:h-64 bg-slate-900 text-slate-100 p-3 sm:p-4 rounded-lg border border-slate-700 font-mono text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-laravel-amber resize-none"
                            placeholder='{"users": [{"id": 1, "name": "Alice"}]}'
                        ></textarea>
                        <button 
                            onclick="convertFormat()"
                            class="mt-3 sm:mt-4 w-full px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3 bg-gradient-to-r from-laravel-red to-laravel-amber text-white rounded-lg font-semibold hover:shadow-lg transition-all text-sm sm:text-base">
                            Convert →
                        </button>
                    </div>
                    
                    <!-- Output -->
                    <div class="bg-slate-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-700">
                        <div class="flex items-center justify-between mb-3 sm:mb-4">
                            <h3 class="text-base sm:text-lg font-bold text-white">To</h3>
                            <div class="flex items-center gap-2">
                                <select 
                                    id="converter-to-format"
                                    onchange="convertFormat()"
                                    class="px-2 sm:px-3 py-1 bg-slate-700 text-slate-200 text-[10px] sm:text-xs font-mono rounded border border-slate-600 focus:outline-none focus:ring-2 focus:ring-laravel-amber">
                                    <option value="json">JSON</option>
                                    <option value="yaml">YAML</option>
                                    <option value="toon">TOON</option>
                                </select>
                                <button 
                                    onclick="copyConverterOutput()"
                                    class="px-3 sm:px-4 py-1 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs sm:text-sm rounded transition-all">
                                    Copy
                                </button>
                            </div>
                        </div>
                        <pre id="converter-output" class="w-full h-48 sm:h-56 md:h-64 bg-slate-900 text-slate-100 p-3 sm:p-4 rounded-lg border border-slate-700 font-mono text-xs sm:text-sm overflow-auto whitespace-pre-wrap -webkit-overflow-scrolling-touch"></pre>
                    </div>
                </div>
                
                <div id="converter-error" class="mt-4 hidden p-3 sm:p-4 bg-red-900/30 border border-red-500/50 rounded-lg text-red-400 text-xs sm:text-sm"></div>
            </div>
        </div>
    </section>

    <script>
        let currentConverterFormat = 'json';
        
        function setConverterFormat(format) {
            currentConverterFormat = format;
            document.getElementById('converter-from-format').textContent = format.toUpperCase();
            
            ['json', 'yaml', 'toon'].forEach(f => {
                const btn = document.getElementById('converter-btn-' + f);
                if (f === format) {
                    btn.classList.add('border-laravel-amber', 'bg-slate-700');
                    btn.classList.remove('border-transparent');
                } else {
                    btn.classList.remove('border-laravel-amber', 'bg-slate-700');
                    btn.classList.add('border-transparent');
                }
            });
            
            const input = document.getElementById('converter-input');
            const placeholders = {
                json: '{"users": [{"id": 1, "name": "Alice"}]}',
                yaml: 'users:\n  - id: 1\n    name: Alice',
                toon: 'users[1]{id,name}:\n  1,Alice'
            };
            input.placeholder = placeholders[format];
        }
        
        function convertFormat() {
            const input = document.getElementById('converter-input').value;
            const toFormat = document.getElementById('converter-to-format').value;
            const outputEl = document.getElementById('converter-output');
            const errorEl = document.getElementById('converter-error');
            
            errorEl.classList.add('hidden');
            
            if (!input.trim()) {
                errorEl.textContent = 'Please enter input data';
                errorEl.classList.remove('hidden');
                return;
            }
            
            fetch('?action=convert', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    from: currentConverterFormat,
                    to: toFormat,
                    data: input
                })
            })
            .then(r => r.json())
            .then(result => {
                if (result.error) {
                    errorEl.textContent = result.error;
                    errorEl.classList.remove('hidden');
                } else {
                    outputEl.textContent = result.output;
                }
            })
            .catch(err => {
                errorEl.textContent = 'Error: ' + err.message;
                errorEl.classList.remove('hidden');
            });
        }
        
        function copyConverterOutput() {
            const output = document.getElementById('converter-output').textContent;
            navigator.clipboard.writeText(output);
        }
        
        setConverterFormat('json');
    </script>

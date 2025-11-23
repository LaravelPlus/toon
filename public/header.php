<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'TOON Format - LaravelPlus Package'; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="TOON (Token-Oriented Object Notation) - A compact, LLM-friendly data format for Laravel. Convert between JSON, YAML, and TOON formats. Optimized for AI/LLM token efficiency.">
    <meta name="keywords" content="TOON, Token-Oriented Object Notation, Laravel, PHP, JSON, YAML, data format, LLM, AI, token optimization, LaravelPlus">
    <meta name="author" content="LaravelPlus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://laravelplus.dev/toon">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://laravelplus.dev/toon">
    <meta property="og:title" content="<?php echo $pageTitle ?? 'TOON Format - LaravelPlus Package'; ?>">
    <meta property="og:description" content="TOON (Token-Oriented Object Notation) - A compact, LLM-friendly data format for Laravel. Optimized for AI/LLM token efficiency.">
    <meta property="og:image" content="https://laravelplus.dev/toon/og-image.png">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://laravelplus.dev/toon">
    <meta name="twitter:title" content="<?php echo $pageTitle ?? 'TOON Format - LaravelPlus Package'; ?>">
    <meta name="twitter:description" content="TOON (Token-Oriented Object Notation) - A compact, LLM-friendly data format for Laravel. Optimized for AI/LLM token efficiency.">
    <meta name="twitter:image" content="https://laravelplus.dev/toon/og-image.png">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <!-- Tailwind CSS v4 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        laravel: {
                            red: '#FF2D20',
                            amber: '#F59E0B',
                            gray: {
                                50: '#F9FAFB',
                                100: '#F3F4F6',
                                200: '#E5E7EB',
                                300: '#D1D5DB',
                                400: '#9CA3AF',
                                500: '#6B7280',
                                600: '#4B5563',
                                700: '#374151',
                                800: '#1F2937',
                                900: '#111827',
                            }
                        }
                    }
                }
            }
        }
    </script>
    <!-- Vue 3 CDN -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .code-block {
            font-family: 'Fira Code', 'Courier New', monospace;
            line-height: 1.6;
        }
        
        .json { color: #10B981; }
        .yaml { color: #F59E0B; }
        .toon { color: #3B82F6; }
        
        .gradient-bg {
            background: linear-gradient(135deg, #FF2D20 0%, #F59E0B 100%);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .copy-button {
            transition: all 0.2s ease;
        }
        
        .copy-button:hover {
            transform: scale(1.05);
        }
        
        .copy-button:active {
            transform: scale(0.95);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .sticky-sidebar {
            position: sticky;
            top: 2rem;
            align-self: start;
        }
        
        /* Mobile optimizations */
        @media (max-width: 1023px) {
            .sticky-sidebar {
                position: relative;
                top: 0;
            }
        }
        
        /* Better code block scrolling on mobile */
        @media (max-width: 640px) {
            pre {
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                word-break: break-word;
                overflow-wrap: break-word;
                max-width: 100%;
            }
            
            .code-block {
                font-size: 10px;
                line-height: 1.4;
                word-break: break-word;
                overflow-wrap: break-word;
                max-width: 100%;
            }
            
            /* Ensure examples don't overflow */
            #examples .grid > div {
                max-width: 100%;
                overflow: hidden;
            }
        }
        
        @keyframes gradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }
        
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }
        
        /* Custom Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1e293b;
            border-radius: 6px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 6px;
            border: 2px solid #1e293b;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        /* Firefox scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: #475569 #1e293b;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div id="app">
    <!-- Header -->
    <header class="bg-slate-800/95 backdrop-blur-md shadow-sm border-b border-slate-700 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="/" class="flex items-center gap-2 md:gap-3 group">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-laravel-red to-laravel-amber rounded-xl flex items-center justify-center text-xl md:text-2xl shadow-lg group-hover:scale-110 transition-transform">
                        🎨
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold bg-gradient-to-r from-laravel-red to-laravel-amber bg-clip-text text-transparent">TOON</h1>
                        <p class="text-[10px] md:text-xs text-slate-400 font-medium hidden sm:block">LaravelPlus Package</p>
                    </div>
                </a>
                
                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-4 xl:gap-6">
                    <a href="/demo" class="text-slate-300 hover:text-laravel-amber transition-colors font-medium text-sm xl:text-base">Demo</a>
                    <a href="/playground" class="text-slate-300 hover:text-laravel-amber transition-colors font-medium text-sm xl:text-base">Playground</a>
                    <a href="/converter" class="text-slate-300 hover:text-laravel-amber transition-colors font-medium text-sm xl:text-base">Converter</a>
                    <a href="https://github.com/LaravelPlus/toon" target="_blank" rel="noopener noreferrer" class="text-slate-300 hover:text-laravel-amber transition-colors p-2 hover:bg-slate-700 rounded-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-label="GitHub">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>
                    <a href="https://packagist.org/packages/laravelplus/toon" target="_blank" rel="noopener noreferrer" class="px-4 xl:px-5 py-2 xl:py-2.5 bg-gradient-to-r from-laravel-red to-laravel-amber text-white rounded-lg hover:shadow-lg transition-all text-xs xl:text-sm font-semibold flex items-center gap-2">
                        <svg class="w-3.5 xl:w-4 h-3.5 xl:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="hidden xl:inline">Install</span>
                        <span class="xl:hidden">Get</span>
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button 
                    id="mobile-menu-button"
                    class="lg:hidden p-2 text-slate-300 hover:text-laravel-amber hover:bg-slate-700 rounded-lg transition-colors"
                    aria-label="Toggle menu"
                    onclick="toggleMobileMenu()">
                    <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="lg:hidden hidden pb-4 border-t border-slate-700">
                <div class="flex flex-col gap-2 pt-4">
                    <a href="/demo" class="px-4 py-2 text-slate-300 hover:text-laravel-amber hover:bg-slate-700 rounded-lg transition-colors font-medium">Demo</a>
                    <a href="/playground" class="px-4 py-2 text-slate-300 hover:text-laravel-amber hover:bg-slate-700 rounded-lg transition-colors font-medium">Playground</a>
                    <a href="/converter" class="px-4 py-2 text-slate-300 hover:text-laravel-amber hover:bg-slate-700 rounded-lg transition-colors font-medium">Converter</a>
                    <div class="flex items-center gap-4 px-4 pt-2">
                        <a href="https://github.com/LaravelPlus/toon" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-4 py-2 text-slate-300 hover:text-laravel-amber hover:bg-slate-700 rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <span>GitHub</span>
                        </a>
                        <a href="https://packagist.org/packages/laravelplus/toon" target="_blank" rel="noopener noreferrer" class="flex-1 px-4 py-2 bg-gradient-to-r from-laravel-red to-laravel-amber text-white rounded-lg hover:shadow-lg transition-all text-sm font-semibold flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Install
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            
            menu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        }
        
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');
            
            if (!menu.contains(event.target) && !button.contains(event.target) && !menu.classList.contains('hidden')) {
                toggleMobileMenu();
            }
        });
    </script>


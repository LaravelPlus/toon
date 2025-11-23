#!/bin/bash

# TOON Package Demo Server
# This script starts a PHP development server for the demo

echo "🎨 Starting TOON Format Demo Server..."
echo ""
echo "📍 Server will be available at: http://localhost:8000"
echo "📝 Demo: http://localhost:8000/"
echo "🎮 Playground: http://localhost:8000/playground"
echo "🔄 Converter: http://localhost:8000/converter"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

# Check if PHP is available
if ! command -v php &> /dev/null; then
    echo "❌ Error: PHP is not installed or not in PATH"
    exit 1
fi

# Check if vendor/autoload.php exists
if [ ! -f "vendor/autoload.php" ]; then
    echo "⚠️  Warning: vendor/autoload.php not found"
    echo "   Running: composer install"
    composer install
fi

# Start PHP development server with router
php -S localhost:8000 -t public public/index.php


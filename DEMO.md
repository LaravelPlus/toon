# TOON Format Demo

This demo showcases the TOON (Token-Oriented Object Notation) format with interactive examples.

## Quick Start

### Option 1: Using the start script
```bash
./start-demo.sh
```

### Option 2: Using PHP directly
```bash
php -S localhost:8000 -t public public/demo.php
```

### Option 3: Using PHP with custom port
```bash
php -S localhost:8080 -t public public/demo.php
```

## Access the Demo

Once the server is running, open your browser and visit:

**http://localhost:8000**

## What's Included

The demo showcases:

1. **Basic Tabular Array** - Shows how uniform arrays of objects are encoded
2. **Products Array** - Demonstrates efficiency with more fields
3. **Complex Nested Data** - Shows mixed data types (objects, arrays, tabular arrays)
4. **Inline Array** - Arrays of primitives
5. **Simple Object** - YAML-style object encoding

Each example includes:
- JSON format comparison
- TOON format output
- Size comparison and space savings
- Round-trip validation

## Features Demonstrated

- ✅ Key included in declaration: `users[2]{id,name,role}:`
- ✅ Field names declared once
- ✅ Compact comma-separated rows
- ✅ Proper 2-space indentation
- ✅ Token efficiency (50-70% reduction)
- ✅ Lossless encoding/decoding

## Stopping the Server

Press `Ctrl+C` in the terminal where the server is running.


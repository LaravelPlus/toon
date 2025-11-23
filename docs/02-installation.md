# Installation

## Requirements

The Laravel TOON package has the following requirements:

- PHP 8.4 or higher
- Laravel 12.0 or higher
- Composer for dependency management

### PHP Extensions

The package requires the following PHP extensions (typically included with PHP):

- `json` - For JSON conversion support
- `mbstring` - For string manipulation
- `xml` - For XML conversion support

### Optional Dependencies

For XLSX support, the package uses `phpoffice/phpspreadsheet`, which requires:

- PHP extension `zip` for reading/writing Excel files
- PHP extension `xml` for XML processing
- PHP extension `gd` or `imagick` (optional, for image handling in spreadsheets)

For YAML support, the package uses `symfony/yaml`, which is included as a dependency.

## Installation via Composer

Install the package using Composer:

```bash
composer require laravelplus/toon
```

This will install the package and all its dependencies, including:

- `illuminate/support` - Laravel support components
- `illuminate/database` - Laravel database components
- `symfony/yaml` - YAML parsing and generation
- `phpoffice/phpspreadsheet` - Excel file support

## Service Provider Registration

The package automatically registers its service provider through Laravel's package discovery. No manual registration is required.

The `ToonServiceProvider` is automatically discovered and registered when you install the package via Composer.

## Configuration

### Publishing Configuration

To customize the package configuration, publish the configuration file:

```bash
php artisan vendor:publish --tag=toon-config
```

This will create a `config/toon.php` file in your application's config directory.

### Configuration Options

The configuration file contains three main sections:

#### Encoding Configuration

```php
'encoding' => [
    'tabular_threshold' => 2,
    'max_depth' => 100,
],
```

**tabular_threshold** (integer, default: 2)
- Minimum number of items in an array before using tabular format
- Tabular format is more compact for uniform arrays of objects
- Arrays with fewer items will use inline or object format

**max_depth** (integer, default: 100)
- Maximum nesting depth for encoding
- Prevents infinite recursion in deeply nested structures
- Throws an exception if exceeded

#### LLM Configuration

```php
'llm' => [
    'validate_array_lengths' => true,
    'validate_field_counts' => true,
],
```

**validate_array_lengths** (boolean, default: true)
- Whether to validate array length declarations when decoding
- When enabled, validates that `[N]` declarations match actual array lengths
- Recommended for LLM response validation

**validate_field_counts** (boolean, default: true)
- Whether to validate field counts in tabular arrays when decoding
- When enabled, validates that each row has the correct number of fields
- Recommended for LLM response validation

#### Cache Configuration

```php
'cache' => [
    'enabled' => env('TOON_CACHE_ENABLED', true),
    'store' => env('TOON_CACHE_STORE', null),
    'prefix' => env('TOON_CACHE_PREFIX', 'toon:'),
    'ttl' => env('TOON_CACHE_TTL', 3600),
    'operations' => [
        'encode' => env('TOON_CACHE_ENCODE', true),
        'decode' => env('TOON_CACHE_DECODE', false),
        'eloquent' => env('TOON_CACHE_ELOQUENT', true),
        'collection' => env('TOON_CACHE_COLLECTION', true),
        'query_builder' => env('TOON_CACHE_QUERY_BUILDER', true),
        'llm' => env('TOON_CACHE_LLM', true),
        'json' => env('TOON_CACHE_JSON', false),
        'xml' => env('TOON_CACHE_XML', false),
    ],
],
```

**enabled** (boolean, default: true)
- Master switch for caching functionality
- Set to `false` to disable all caching

**store** (string|null, default: null)
- Cache store to use (file, database, array, redis, etc.)
- Set to `null` to use Laravel's default cache store
- Must be a valid cache store configured in `config/cache.php`

**prefix** (string, default: 'toon:')
- Prefix for all TOON cache keys
- Helps organize cache keys and avoid conflicts

**ttl** (integer|null, default: 3600)
- Default time-to-live in seconds for cached entries
- Set to `null` for forever caching (until manually cleared)
- Can be overridden per operation

**operations** (array)
- Fine-grained control over which operations are cached
- Each operation can be enabled/disabled independently
- Operations: `encode`, `decode`, `eloquent`, `collection`, `query_builder`, `llm`, `json`, `xml`

### Environment Variables

You can configure the package using environment variables in your `.env` file:

```env
# Cache Configuration
TOON_CACHE_ENABLED=true
TOON_CACHE_STORE=redis
TOON_CACHE_PREFIX=toon:
TOON_CACHE_TTL=3600

# Operation-specific cache settings
TOON_CACHE_ENCODE=true
TOON_CACHE_DECODE=false
TOON_CACHE_ELOQUENT=true
TOON_CACHE_COLLECTION=true
TOON_CACHE_QUERY_BUILDER=true
TOON_CACHE_LLM=true
TOON_CACHE_JSON=false
TOON_CACHE_XML=false
```

## Facade Registration

The package automatically registers the `Toon` facade. You can use it directly:

```php
use LaravelPlus\Toon\Facades\Toon;

$toon = Toon::encode($data);
```

## Helper Function

The package provides a global `toon()` helper function that's automatically loaded:

```php
$toon = toon($data)->encode();
```

## Verification

To verify the installation, you can test encoding and decoding:

```php
use LaravelPlus\Toon\Facades\Toon;

$data = ['users' => [['id' => 1, 'name' => 'Alice']]];
$toon = Toon::encode($data);
$decoded = Toon::decode($toon);

// Should output: true
var_dump($decoded === $data);
```

## Troubleshooting

### Service Provider Not Found

If you encounter issues with service provider registration:

1. Clear the configuration cache:
   ```bash
   php artisan config:clear
   ```

2. Clear the application cache:
   ```bash
   php artisan cache:clear
   ```

3. Run composer dump-autoload:
   ```bash
   composer dump-autoload
   ```

### Cache Store Issues

If you're using a custom cache store:

1. Ensure the store is properly configured in `config/cache.php`
2. Verify the store name matches exactly (case-sensitive)
3. Check that the cache driver is properly installed and configured

### Memory Issues

For large datasets:

1. Consider disabling caching for decode operations
2. Use chunked processing for Query Builder operations
3. Increase PHP memory limit if needed

## Next Steps

- [Getting Started](03-getting-started.md) - Learn basic usage patterns
- [Configuration Reference](09-api-reference.md#configuration) - Detailed configuration options
- [Advanced Usage](08-advanced-usage.md) - Customization and extension


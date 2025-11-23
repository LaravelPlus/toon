# Advanced Usage

This document covers advanced usage patterns, including custom strategies, converters, caching, dependency injection, and extending the package.

## Custom Encoding Strategies

Create custom encoding strategies for specialized data structures.

### Implementing a Custom Strategy

```php
use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Encoding\AbstractEncodingStrategy;

class CustomEncodingStrategy extends AbstractEncodingStrategy implements EncodingStrategyInterface
{
    public function canEncode(mixed $value): bool
    {
        // Determine if this strategy can handle the value
        return is_array($value) && isset($value['_type']) && $value['_type'] === 'custom';
    }

    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100, ?string $key = null): string
    {
        // Custom encoding logic
        if (!is_array($value)) {
            throw new \InvalidArgumentException('Value must be an array');
        }

        $result = '';
        // Your custom encoding logic here
        return $result;
    }
}
```

### Registering Custom Strategies

Register your custom strategy in the encoding factory:

```php
use LaravelPlus\Toon\Encoding\EncodingStrategyFactory;

class CustomEncodingStrategyFactory extends EncodingStrategyFactory
{
    public function createForArray(array $array): EncodingStrategyInterface
    {
        // Try custom strategy first
        $customStrategy = new CustomEncodingStrategy();
        if ($customStrategy->canEncode($array)) {
            return $customStrategy;
        }

        // Fall back to default strategies
        return parent::createForArray($array);
    }
}
```

## Custom Parsing Strategies

Create custom parsing strategies for specialized TOON structures.

### Implementing a Custom Parser

```php
use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;
use LaravelPlus\Toon\Parsing\AbstractParsingStrategy;

class CustomParsingStrategy extends AbstractParsingStrategy implements ParsingStrategyInterface
{
    public function canParse(string $content): bool
    {
        // Determine if this strategy can parse the content
        return str_starts_with($content, 'custom:');
    }

    public function parse(
        string $content,
        array $lines,
        int $currentLineIndex,
        array &$current,
        array &$indentStack,
        array &$stack
    ): array {
        // Custom parsing logic
        return [
            'key' => 'parsed_key',
            'value' => 'parsed_value',
            'shouldPush' => false,
        ];
    }
}
```

## Custom Converters

Create custom format converters for additional formats.

### Implementing a Custom Converter

```php
use LaravelPlus\Toon\Contracts\FormatConverterInterface;
use LaravelPlus\Toon\Abstract\AbstractToonConverter;

class CustomFormatConverter extends AbstractToonConverter implements FormatConverterInterface
{
    public function toFormat(string $toon): string
    {
        // Convert TOON to your custom format
        $data = \LaravelPlus\Toon\Toon::decode($toon);
        // Convert $data to your format
        return $customFormat;
    }

    public function fromFormat(string $format): string
    {
        // Convert your custom format to TOON
        $data = $this->parseCustomFormat($format);
        return \LaravelPlus\Toon\Toon::encode($data);
    }

    private function parseCustomFormat(string $format): array
    {
        // Parse your custom format
        return [];
    }
}
```

### Using Custom Converters

```php
use LaravelPlus\Toon\Converters\CustomFormatConverter;

$converter = new CustomFormatConverter();
$customFormat = $converter->toFormat($toon);
$toon = $converter->fromFormat($customFormat);
```

## Caching

The package includes comprehensive caching support for improved performance.

### Cache Configuration

Configure caching in `config/toon.php`:

```php
'cache' => [
    'enabled' => true,
    'store' => 'redis', // or 'file', 'database', etc.
    'prefix' => 'toon:',
    'ttl' => 3600, // 1 hour
    'operations' => [
        'encode' => true,
        'decode' => false,
        'eloquent' => true,
        'collection' => true,
        'query_builder' => true,
        'llm' => true,
        'json' => false,
        'xml' => false,
    ],
],
```

### Custom TTL per Operation

Override TTL for specific operations:

```php
// Cache for 2 hours
$toon = Toon::encode($data, ttl: 7200);

// Cache for 30 minutes
$toon = Toon::fromEloquent($user, null, 1800);
```

### Cache Management

Manage cache programmatically:

```php
// Clear all TOON cache
Toon::clearCache();

// Forget specific cache key
Toon::forgetCache('toon:users:1');

// Get cached value
$cached = Toon::getCache('toon:users:1');

// Put value in cache
Toon::putCache('toon:users:1', $toon, ttl: 3600);
```

### Custom Cache Store

Use a custom cache store:

```php
// In config/toon.php
'cache' => [
    'store' => 'redis',
    // ...
],
```

Ensure the store is configured in `config/cache.php`:

```php
'stores' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'cache',
    ],
],
```

### Disable Caching

Disable caching globally:

```php
// In config/toon.php
'cache' => [
    'enabled' => false,
],
```

Or disable for specific operations:

```php
'cache' => [
    'operations' => [
        'encode' => false,
        'decode' => false,
    ],
],
```

## Dependency Injection

The package uses Laravel's service container for dependency injection.

### Type-Hinting Interfaces

Inject the TOON manager interface:

```php
use LaravelPlus\Toon\Contracts\ToonManagerInterface;

class MyService
{
    public function __construct(
        private ToonManagerInterface $toon
    ) {}

    public function processData(array $data): string
    {
        return $this->toon->encode($data);
    }
}
```

### Resolving from Container

Resolve the manager from the container:

```php
$toon = app(ToonManagerInterface::class);
$encoded = $toon->encode($data);
```

### Binding Custom Implementations

Bind custom implementations:

```php
use LaravelPlus\Toon\Contracts\ToonManagerInterface;

// In a service provider
$this->app->bind(ToonManagerInterface::class, function ($app) {
    return new CustomToonManager();
});
```

## Extending the Package

### Custom Service Provider

Extend the service provider to add custom functionality:

```php
use LaravelPlus\Toon\ToonServiceProvider;

class CustomToonServiceProvider extends ToonServiceProvider
{
    public function boot(): void
    {
        parent::boot();
        
        // Your custom boot logic
    }

    public function register(): void
    {
        parent::register();
        
        // Your custom registration logic
    }
}
```

### Custom Facade

Create a custom facade with additional methods:

```php
use LaravelPlus\Toon\Facades\Toon;

class CustomToon extends Toon
{
    public static function customMethod()
    {
        // Custom functionality
    }
}
```

### Custom Helper Function

Add custom helper functions:

```php
if (!function_exists('custom_toon')) {
    function custom_toon($data)
    {
        // Custom helper logic
        return toon($data)->encode();
    }
}
```

## Performance Optimization

### Encoding Optimization

1. **Structure data uniformly**: Use consistent array structures
2. **Limit nesting depth**: Avoid very deep nesting
3. **Use tabular format**: Structure data for tabular encoding when possible
4. **Enable caching**: Cache frequently encoded data

### Decoding Optimization

1. **Disable validation when not needed**: Skip validation for trusted sources
2. **Use chunked processing**: Process large datasets in chunks
3. **Cache decoded data**: Cache frequently accessed decoded data
4. **Optimize parsing**: Use appropriate parsing strategies

### Memory Optimization

1. **Use chunked processing**: Process large datasets in chunks
2. **Disable caching for one-time operations**: Save memory for temporary operations
3. **Select only needed columns**: Limit data size from database queries
4. **Stream processing**: Process data in streams when possible

## Custom Validation Handlers

Create custom validation handlers:

```php
use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;

class CustomValidator implements ValidationHandlerInterface
{
    public function handle(string $toon): array
    {
        $errors = [];
        
        // Your custom validation logic
        if (!$this->isValid($toon)) {
            $errors[] = 'Custom validation failed';
        }
        
        if (!empty($errors)) {
            return [
                'valid' => false,
                'errors' => $errors,
            ];
        }
        
        // Pass to next handler
        if ($this->nextHandler !== null) {
            return $this->nextHandler->handle($toon);
        }
        
        return ['valid' => true, 'errors' => []];
    }

    private function isValid(string $toon): bool
    {
        // Your validation logic
        return true;
    }
}
```

## Custom Database Converters

Create custom database converters:

```php
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;

class CustomDatabaseConverter implements DatabaseConverterInterface
{
    public function toToon(): string
    {
        // Convert your data source to TOON
        return '';
    }
}
```

## Event Hooks

While the package doesn't include events by default, you can add them:

```php
// In your service provider
Event::listen('toon.encoded', function ($data, $toon) {
    // Handle encoding event
});

Event::listen('toon.decoded', function ($toon, $data) {
    // Handle decoding event
});
```

## Best Practices

### 1. Use Interfaces

Always type-hint interfaces, not concrete classes:

```php
// Good
public function __construct(ToonManagerInterface $toon) {}

// Less ideal
public function __construct(ToonManager $toon) {}
```

### 2. Extend, Don't Modify

Extend classes rather than modifying package code:

```php
// Good - extend
class CustomToonManager extends ToonManager {}

// Bad - modify package code directly
```

### 3. Cache Strategically

Cache operations that are:
- Expensive to compute
- Frequently accessed
- Relatively static

Don't cache:
- One-time operations
- Frequently changing data
- Very large datasets (use chunking instead)

### 4. Test Custom Code

Always test custom strategies, converters, and handlers:

```php
test('custom encoding strategy works', function () {
    $strategy = new CustomEncodingStrategy();
    $result = $strategy->encode($data);
    expect($result)->toBeString();
});
```

### 5. Document Custom Code

Document your custom implementations:

```php
/**
 * Custom encoding strategy for specialized data structures.
 * 
 * Handles arrays with '_type' => 'custom' key.
 */
class CustomEncodingStrategy extends AbstractEncodingStrategy
{
    // ...
}
```

## Next Steps

- [Architecture](10-architecture.md) - Understanding package architecture
- [API Reference](09-api-reference.md) - Complete API documentation
- [Examples](12-examples.md) - Real-world examples


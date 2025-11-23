# Architecture

This document explains the package architecture, design patterns, and how the components work together.

## Package Structure

The package follows a clean, modular architecture with clear separation of concerns:

```
src/
├── Abstract/           # Abstract base classes
├── Cache/             # Caching functionality
├── Contracts/         # Interfaces
├── Converters/        # Format converters
├── Database/          # Database integration
├── Encoding/          # Encoding strategies
├── Exceptions/        # Custom exceptions
├── Facades/           # Laravel facades
├── Factories/         # Factory classes
├── Llm/               # LLM-specific features
├── Parsing/           # Parsing strategies
└── Validation/        # Validation handlers
```

## Design Patterns

### Strategy Pattern

The package uses the Strategy pattern for encoding and parsing operations.

#### Encoding Strategies

Different encoding strategies handle different data structures:

- `TabularArrayEncodingStrategy` - For uniform arrays of objects
- `InlineArrayEncodingStrategy` - For arrays of primitives
- `ObjectEncodingStrategy` - For associative arrays and nested structures
- `ScalarEncodingStrategy` - For primitive values

The `EncodingStrategyFactory` selects the appropriate strategy based on the data structure.

#### Parsing Strategies

Different parsing strategies handle different TOON structures:

- `TabularArrayParsingStrategy` - Parses tabular arrays
- `InlineArrayParsingStrategy` - Parses inline arrays
- `ObjectKeyParsingStrategy` - Parses object keys
- `KeyValueParsingStrategy` - Parses key-value pairs

The `ParsingStrategyFactory` selects the appropriate strategy based on the TOON content.

### Factory Pattern

Factories are used to create appropriate instances:

- `EncodingStrategyFactory` - Creates encoding strategies
- `ParsingStrategyFactory` - Creates parsing strategies
- `ConverterFactory` - Creates database converters

### Chain of Responsibility Pattern

The validation system uses the Chain of Responsibility pattern:

```
SyntaxValidator -> ArrayLengthValidator -> FieldCountValidator -> StructureValidator
```

Each validator handles a specific aspect of validation and passes to the next if validation passes.

### Adapter Pattern

Database adapters convert different data sources to a common format:

- `EloquentModelAdapter` - Adapts Eloquent models
- `EloquentCollectionAdapter` - Adapts Eloquent collections
- `QueryBuilderAdapter` - Adapts query builders
- `CollectionAdapter` - Adapts Laravel collections

## Core Components

### ToonManager

The `ToonManager` is the central class that coordinates all TOON operations. It:

- Delegates encoding/decoding to the `Toon` class
- Manages caching through `ToonCacheManager`
- Uses factories to create converters
- Handles validation through `ValidationChain`

### Toon Class

The `Toon` class provides the core encoding and decoding functionality:

- Uses `EncodingStrategyFactory` to select encoding strategies
- Uses `ParsingStrategyFactory` to select parsing strategies
- Handles indentation and nesting
- Manages depth limits

### ToonHelper

The `ToonHelper` class provides a fluent interface:

- Wraps the `ToonManager`
- Provides method chaining
- Auto-detects data types
- Throws appropriate exceptions

## Interface Contracts

The package defines several interfaces to ensure consistency and extensibility:

### ToonManagerInterface

Main interface for TOON operations. Implementations must provide:

- Encoding and decoding methods
- Database conversion methods
- Format conversion methods
- LLM support methods
- Validation methods
- Cache management methods

### EncodingStrategyInterface

Interface for encoding strategies:

```php
interface EncodingStrategyInterface
{
    public function canEncode(mixed $value): bool;
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100, ?string $key = null): string;
}
```

### ParsingStrategyInterface

Interface for parsing strategies:

```php
interface ParsingStrategyInterface
{
    public function canParse(string $content): bool;
    public function parse(string $content, array $lines, int $currentLineIndex, array &$current, array &$indentStack, array &$stack): array;
}
```

### FormatConverterInterface

Interface for format converters:

```php
interface FormatConverterInterface
{
    public function toFormat(string $toon): string;
    public function fromFormat(string $format): string;
}
```

### DatabaseConverterInterface

Interface for database converters:

```php
interface DatabaseConverterInterface
{
    public function toToon(): string;
}
```

## Dependency Injection

The package uses Laravel's service container for dependency injection:

### Service Provider

The `ToonServiceProvider` registers:

- `ToonManagerInterface` bound to `ToonManager`
- Configuration publishing
- Facade registration

### Binding

```php
$this->app->singleton(
    ToonManagerInterface::class,
    ToonManager::class
);
```

### Resolution

Components can be resolved from the container:

```php
$toon = app(ToonManagerInterface::class);
```

## Caching Architecture

### ToonCacheManager

The `ToonCacheManager` handles all caching operations:

- Generates cache keys
- Manages TTL
- Provides remember/forget/get/put methods
- Supports different cache stores

### Cache Key Generation

Cache keys are generated based on:

- Operation type
- Data content (hash)
- Model information (for database operations)
- Query information (for query builder operations)

### Cache Configuration

Caching is configured per operation:

```php
'operations' => [
    'encode' => true,
    'decode' => false,
    // ...
],
```

## Encoding Flow

1. Data is passed to `ToonManager::encode()`
2. `ToonManager` checks cache (if enabled)
3. If not cached, delegates to `Toon::encode()`
4. `Toon::encode()` uses `EncodingStrategyFactory` to select strategy
5. Strategy encodes the data
6. Result is cached (if enabled)
7. Result is returned

## Decoding Flow

1. TOON string is passed to `ToonManager::decode()`
2. `ToonManager` checks cache (if enabled)
3. If not cached, delegates to `Toon::decode()`
4. `Toon::decode()` parses lines and uses `ParsingStrategyFactory` to select strategy
5. Strategy parses the TOON content
6. Result is built recursively with indentation tracking
7. Result is cached (if enabled)
8. Result is returned

## Validation Flow

1. TOON string is passed to `ValidationChain::validate()`
2. Chain starts with `SyntaxValidator`
3. Each validator checks its aspect:
   - Syntax validation
   - Array length validation
   - Field count validation
   - Structure validation
4. If any validator finds errors, chain stops and returns errors
5. If all validators pass, returns success

## Database Conversion Flow

1. Database source (model, collection, query) is passed to `ToonManager`
2. `ToonManager` uses `ConverterFactory` to create appropriate converter
3. Converter uses adapter to convert source to array
4. Array is encoded to TOON using `Toon::encode()`
5. Result is cached (if enabled)
6. Result is returned

## Format Conversion Flow

1. TOON string is passed to format converter
2. Converter decodes TOON to array using `Toon::decode()`
3. Array is converted to target format
4. Result is returned

For reverse conversion:

1. Format string is passed to converter
2. Converter parses format to array
3. Array is encoded to TOON using `Toon::encode()`
4. Result is returned

## Extensibility Points

### Custom Encoding Strategies

Extend `AbstractEncodingStrategy` and implement `EncodingStrategyInterface`:

```php
class CustomEncodingStrategy extends AbstractEncodingStrategy implements EncodingStrategyInterface
{
    // Implementation
}
```

### Custom Parsing Strategies

Extend `AbstractParsingStrategy` and implement `ParsingStrategyInterface`:

```php
class CustomParsingStrategy extends AbstractParsingStrategy implements ParsingStrategyInterface
{
    // Implementation
}
```

### Custom Converters

Implement `FormatConverterInterface` or extend `AbstractToonConverter`:

```php
class CustomConverter implements FormatConverterInterface
{
    // Implementation
}
```

### Custom Validation Handlers

Implement `ValidationHandlerInterface`:

```php
class CustomValidator implements ValidationHandlerInterface
{
    // Implementation
}
```

## Error Handling

### Exception Hierarchy

- `ToonEncodingException` - Encoding errors
- `ToonDecodingException` - Decoding errors

Both extend base PHP exceptions and provide context about the error.

### Error Context

Exceptions include:

- Error message
- Original exception (if wrapped)
- Context information (when available)

## Performance Considerations

### Caching Strategy

- Cache expensive operations (encoding, database conversions)
- Don't cache cheap operations (decoding, simple conversions)
- Use appropriate TTL based on data freshness requirements

### Memory Management

- Use chunked processing for large datasets
- Limit nesting depth to prevent stack overflow
- Clear cache when memory is constrained

### Optimization

- Strategy selection is optimized for common cases
- Factory pattern avoids unnecessary object creation
- Caching reduces redundant computations

## Testing Architecture

The package uses:

- Pest PHP for testing
- Orchestra Testbench for Laravel integration testing
- Unit tests for individual components
- Feature tests for integration scenarios

## Next Steps

- [Validation](11-validation.md) - Validation system details
- [Advanced Usage](08-advanced-usage.md) - Extending the package
- [API Reference](09-api-reference.md) - Complete API documentation


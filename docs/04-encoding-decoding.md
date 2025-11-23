# Encoding and Decoding

This document covers the core encoding and decoding functionality of the TOON package, including encoding strategies, handling nested structures, and performance considerations.

## Core Concepts

TOON encoding converts PHP arrays into a compact, structured text format. The encoding process uses different strategies depending on the data structure:

- **Tabular Arrays**: Uniform arrays of objects with the same structure
- **Inline Arrays**: Arrays of primitive values
- **Objects**: Associative arrays with nested structures
- **Scalar Values**: Primitive values (strings, numbers, booleans, null)

## Encoding Strategies

The package automatically selects the most appropriate encoding strategy based on the data structure.

### Tabular Array Encoding

Tabular arrays are used for uniform arrays of objects. This is the most efficient format for structured data.

```php
$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ],
];

$toon = Toon::encode($data);
```

Output:

```toon
users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user
```

**Requirements for Tabular Format:**
- Array must have at least 2 items (configurable via `tabular_threshold`)
- All items must be associative arrays
- All items must have the same keys (order doesn't matter)
- Keys are sorted alphabetically in the declaration

**Benefits:**
- Declares structure once (`{id,name,role}`)
- Declares array length once (`[2]`)
- Compact row representation
- 50-70% token reduction compared to JSON

### Inline Array Encoding

Inline arrays are used for arrays of primitive values.

```php
$data = [
    'tags' => ['php', 'laravel', 'toon'],
    'numbers' => [1, 2, 3, 4, 5],
];

$toon = Toon::encode($data);
```

Output:

```toon
tags[3]: php,laravel,toon
numbers[5]: 1,2,3,4,5
```

**Characteristics:**
- Declares array length `[N]`
- Comma-separated values on the same line
- Used for arrays of strings, numbers, or booleans

### Object Encoding

Objects are used for associative arrays and nested structures.

```php
$data = [
    'user' => [
        'name' => 'Alice',
        'age' => 30,
        'active' => true,
    ],
];

$toon = Toon::encode($data);
```

Output:

```toon
user:
  name: Alice
  age: 30
  active: true
```

**Characteristics:**
- Uses indentation to indicate nesting
- Each level uses 2 spaces by default
- Key-value pairs on separate lines
- Supports arbitrary nesting depth

### Scalar Value Encoding

Primitive values are encoded directly:

```php
$data = [
    'string' => 'text',
    'integer' => 42,
    'float' => 3.14,
    'boolean' => true,
    'null' => null,
];

$toon = Toon::encode($data);
```

Output:

```toon
string: text
integer: 42
float: 3.14
boolean: true
null: null
```

## Strategy Selection

The encoding strategy factory automatically selects the best strategy:

1. **Tabular Array Strategy** - Checks if array is uniform object array
2. **Inline Array Strategy** - Checks if array contains only primitives
3. **Object Strategy** - Default for mixed or non-uniform arrays

The factory tries strategies in order of specificity, using the first matching strategy.

## Handling Nested Structures

TOON supports arbitrary nesting of all structure types:

```php
$data = [
    'context' => [
        'task' => 'Analysis',
        'metadata' => [
            'version' => '1.0',
            'tags' => ['important', 'urgent'],
        ],
    ],
    'users' => [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ],
    'tags' => ['php', 'laravel'],
];

$toon = Toon::encode($data);
```

Output:

```toon
context:
  task: Analysis
  metadata:
    version: 1.0
    tags[2]: important,urgent
users[2]{id,name}:
  1,Alice
  2,Bob
tags[2]: php,laravel
```

## Edge Cases and Special Values

### Empty Arrays

Empty arrays are encoded as empty inline arrays:

```php
$data = ['items' => []];
$toon = Toon::encode($data);
// items[0]:
```

### Null Values

Null values are explicitly encoded:

```php
$data = ['value' => null];
$toon = Toon::encode($data);
// value: null
```

### Boolean Values

Booleans are encoded as `true` or `false`:

```php
$data = ['active' => true, 'deleted' => false];
$toon = Toon::encode($data);
// active: true
// deleted: false
```

### Numeric Values

Numbers are preserved as-is:

```php
$data = [
    'integer' => 42,
    'float' => 3.14159,
    'negative' => -10,
    'zero' => 0,
];
$toon = Toon::encode($data);
```

### Strings with Special Characters

Strings containing commas, colons, or newlines are handled correctly:

```php
$data = [
    'description' => 'Contains, commas and: colons',
    'multiline' => "Line 1\nLine 2",
];
$toon = Toon::encode($data);
```

### Numeric Keys

Arrays with numeric keys are treated as indexed arrays:

```php
$data = [
    'items' => [
        0 => 'first',
        1 => 'second',
        2 => 'third',
    ],
];
// Encoded as inline array: items[3]: first,second,third
```

### Mixed Arrays

Arrays that don't fit tabular or inline format use object encoding:

```php
$data = [
    'mixed' => [
        'key1' => 'value1',
        'key2' => ['nested' => 'value'],
        0 => 'indexed',
    ],
];
```

## Decoding Process

Decoding converts TOON format back to PHP arrays. The decoder:

1. Parses lines and identifies structure types
2. Tracks indentation levels for nesting
3. Handles tabular arrays by reading rows
4. Validates structure consistency
5. Preserves data types

### Basic Decoding

```php
$toon = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$data = Toon::decode($toon);
// ['users' => [['id' => 1, 'name' => 'Alice'], ['id' => 2, 'name' => 'Bob']]]
```

### Decoding Nested Structures

```php
$toon = "user:\n  name: Alice\n  profile:\n    bio: Developer";
$data = Toon::decode($toon);
// ['user' => ['name' => 'Alice', 'profile' => ['bio' => 'Developer']]]
```

### Type Preservation

TOON preserves PHP data types during encoding and decoding:

```php
$original = [
    'string' => 'text',
    'integer' => 42,
    'float' => 3.14,
    'boolean' => true,
    'null' => null,
];

$toon = Toon::encode($original);
$decoded = Toon::decode($toon);

// Types are preserved
assert(gettype($decoded['string']) === 'string');
assert(gettype($decoded['integer']) === 'integer');
assert(gettype($decoded['float']) === 'double');
assert(gettype($decoded['boolean']) === 'boolean');
assert($decoded['null'] === null);
```

## Performance Considerations

### Encoding Performance

- **Tabular arrays**: Most efficient for uniform data
- **Inline arrays**: Efficient for primitive arrays
- **Objects**: Slightly slower due to indentation handling
- **Nesting depth**: Deeper nesting increases processing time

### Decoding Performance

- **Tabular arrays**: Fast parsing with known structure
- **Inline arrays**: Very fast for primitive arrays
- **Objects**: Requires indentation tracking, slightly slower
- **Validation**: Adds overhead but ensures data integrity

### Memory Usage

- TOON format is memory-efficient for large datasets
- Use chunked processing for very large arrays
- Consider disabling caching for decode operations if memory is limited

### Optimization Tips

1. **Use tabular format**: Structure data as uniform arrays when possible
2. **Limit nesting depth**: Very deep nesting can impact performance
3. **Enable caching**: Cache frequently accessed encoded data
4. **Chunk large datasets**: Process in chunks for very large arrays

## Maximum Depth

The encoding process respects a maximum depth limit (default: 100) to prevent infinite recursion:

```php
// Custom max depth
$toon = Toon::encode($data, maxDepth: 50);
```

If the maximum depth is exceeded, an exception is thrown.

## Error Handling

### Encoding Errors

```php
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

try {
    $toon = Toon::encode($data);
} catch (ToonEncodingException $e) {
    // Handle encoding error
    echo $e->getMessage();
}
```

Common encoding errors:
- Maximum depth exceeded
- Invalid data types
- Circular references (not supported)

### Decoding Errors

```php
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

try {
    $data = Toon::decode($toon);
} catch (ToonDecodingException $e) {
    // Handle decoding error
    echo $e->getMessage();
}
```

Common decoding errors:
- Invalid syntax
- Mismatched array lengths
- Invalid field counts
- Malformed structure

## Round-Trip Testing

Always verify data integrity with round-trip testing:

```php
$original = ['users' => [['id' => 1, 'name' => 'Alice']]];
$toon = Toon::encode($original);
$decoded = Toon::decode($toon);

// Should be true
assert($decoded === $original);
```

## Best Practices

1. **Structure data uniformly**: Use consistent array structures for tabular encoding
2. **Validate after decoding**: Always validate decoded data, especially from external sources
3. **Handle errors gracefully**: Use try-catch blocks for encoding/decoding operations
4. **Test edge cases**: Test with empty arrays, null values, and special characters
5. **Monitor performance**: Profile encoding/decoding for large datasets

## Next Steps

- [Database Integration](05-database-integration.md) - Encoding database results
- [LLM Support](06-llm-support.md) - LLM-specific encoding features
- [Advanced Usage](08-advanced-usage.md) - Custom encoding strategies
- [API Reference](09-api-reference.md) - Complete API documentation


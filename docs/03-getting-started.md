# Getting Started

This guide will help you get started with the Laravel TOON package. You'll learn the basic concepts and common usage patterns.

## Quick Start

The simplest way to use TOON is to encode a PHP array:

```php
use LaravelPlus\Toon\Facades\Toon;

$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ],
];

$toon = Toon::encode($data);
```

This produces:

```toon
users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user
```

To decode it back:

```php
$decoded = Toon::decode($toon);
// $decoded === $data
```

## Using the Facade

The `Toon` facade provides static access to all TOON operations:

```php
use LaravelPlus\Toon\Facades\Toon;

// Encoding
$toon = Toon::encode($data);

// Decoding
$data = Toon::decode($toon);

// Database integration
$toon = Toon::fromEloquent($user);
$toon = Toon::fromEloquentCollection($users);
$toon = Toon::fromQueryBuilder($query);

// Format conversion
$json = Toon::toJson($toon);
$xml = Toon::toXml($toon);

// LLM support
$toon = Toon::forLlm($data);
$data = Toon::fromLlm($toon);
```

## Using the Helper Function

The `toon()` helper function provides a fluent interface:

```php
// Fluent style - pass data to toon()
$toon = toon($data)->encode();
$decoded = toon($toon)->decode();

// Direct style - call methods directly
$toon = toon()->encode($data);
$decoded = toon()->decode($toon);

// Database operations
$toon = toon($user)->fromEloquent();
$toon = toon($users)->fromEloquentCollection(['profile']);

// Format conversion
$json = toon($toon)->toJson();
$toon = toon($json)->fromJson();
```

The helper function automatically detects the type of data passed to it and provides appropriate methods.

## Basic Encoding Examples

### Simple Object

```php
$data = [
    'name' => 'Alice',
    'age' => 30,
    'active' => true,
];

$toon = Toon::encode($data);
```

Output:

```toon
name: Alice
age: 30
active: true
```

### Array of Primitives

```php
$data = [
    'tags' => ['php', 'laravel', 'toon'],
];

$toon = Toon::encode($data);
```

Output:

```toon
tags[3]: php,laravel,toon
```

### Array of Objects (Tabular Format)

```php
$data = [
    'products' => [
        ['sku' => 'ABC123', 'name' => 'Widget', 'price' => 29.99],
        ['sku' => 'XYZ789', 'name' => 'Gadget', 'price' => 49.99],
    ],
];

$toon = Toon::encode($data);
```

Output:

```toon
products[2]{name,price,sku}:
  Widget,29.99,ABC123
  Gadget,49.99,XYZ789
```

### Nested Structures

```php
$data = [
    'user' => [
        'name' => 'Alice',
        'profile' => [
            'bio' => 'Developer',
            'location' => 'New York',
        ],
        'tags' => ['php', 'laravel'],
    ],
];

$toon = Toon::encode($data);
```

Output:

```toon
user:
  name: Alice
  profile:
    bio: Developer
    location: New York
  tags[2]: php,laravel
```

## Basic Decoding Examples

### Decoding Simple TOON

```php
$toon = "name: Alice\nage: 30";
$data = Toon::decode($toon);
// ['name' => 'Alice', 'age' => 30]
```

### Decoding Tabular Arrays

```php
$toon = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$data = Toon::decode($toon);
// ['users' => [['id' => 1, 'name' => 'Alice'], ['id' => 2, 'name' => 'Bob']]]
```

### Decoding Inline Arrays

```php
$toon = "tags[3]: php,laravel,toon";
$data = Toon::decode($toon);
// ['tags' => ['php', 'laravel', 'toon']]
```

## Common Patterns

### Round-Trip Conversion

Verify data integrity by encoding and decoding:

```php
$original = ['users' => [['id' => 1, 'name' => 'Alice']]];
$toon = Toon::encode($original);
$decoded = Toon::decode($toon);

if ($decoded === $original) {
    echo "Data integrity maintained";
}
```

### Working with Database Results

Convert Eloquent models directly:

```php
use App\Models\User;

$user = User::find(1);
$toon = Toon::fromEloquent($user);

// With relationships
$toon = Toon::fromEloquent($user, ['posts', 'comments']);
```

### Converting to Other Formats

Convert TOON to JSON for API responses:

```php
$toon = Toon::encode($data);
$json = Toon::toJson($toon);

// Or directly from array
$json = Toon::toJson(Toon::encode($data));
```

### Building LLM Prompts

Create prompts with TOON data:

```php
$prompt = Toon::prompt()
    ->system('You are a helpful assistant')
    ->user('Analyze this user data')
    ->withData(['users' => User::all()->toArray()])
    ->build();
```

## Error Handling

The package throws exceptions for invalid operations:

```php
use LaravelPlus\Toon\Exceptions\ToonEncodingException;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

try {
    $toon = Toon::encode($data);
} catch (ToonEncodingException $e) {
    // Handle encoding error
    echo $e->getMessage();
}

try {
    $data = Toon::decode($toon);
} catch (ToonDecodingException $e) {
    // Handle decoding error
    echo $e->getMessage();
}
```

## Type Handling

TOON preserves PHP data types:

```php
$data = [
    'string' => 'text',
    'integer' => 42,
    'float' => 3.14,
    'boolean' => true,
    'null' => null,
    'array' => [1, 2, 3],
];

$toon = Toon::encode($data);
$decoded = Toon::decode($toon);

// Types are preserved
var_dump($decoded['integer']); // int(42)
var_dump($decoded['float']);   // float(3.14)
var_dump($decoded['boolean']); // bool(true)
var_dump($decoded['null']);    // NULL
```

## Best Practices

### Use Tabular Format for Uniform Arrays

When you have arrays of objects with the same structure, TOON automatically uses tabular format for efficiency:

```php
// Good: Uniform structure
$users = [
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2, 'name' => 'Bob'],
];

// Less efficient: Mixed structures
$users = [
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2], // Missing 'name'
];
```

### Handle Large Datasets

For large datasets, use chunked processing:

```php
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 1000
) as $chunkToon) {
    // Process each chunk
    echo $chunkToon;
}
```

### Validate LLM Responses

Always validate TOON strings from LLM responses:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $data = $result['data'];
} else {
    foreach ($result['errors'] as $error) {
        echo "Error: {$error}\n";
    }
}
```

## Next Steps

- [Encoding and Decoding](04-encoding-decoding.md) - Deep dive into encoding strategies
- [Database Integration](05-database-integration.md) - Working with Eloquent and Query Builder
- [LLM Support](06-llm-support.md) - LLM-specific features and prompt building
- [Format Converters](07-format-converters.md) - Converting between formats


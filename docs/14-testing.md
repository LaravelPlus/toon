# Testing

This document covers testing the Laravel TOON package, including running tests, writing custom tests, and code quality tools.

## Running Tests

### Using Pest

The package uses Pest PHP for testing. Run tests with:

```bash
./vendor/bin/pest
```

### Using PHPUnit

You can also run tests with PHPUnit:

```bash
./vendor/bin/phpunit
```

### Running Specific Tests

Run tests for a specific file:

```bash
./vendor/bin/pest tests/Unit/ToonTest.php
```

Run tests matching a pattern:

```bash
./vendor/bin/pest --filter=encoding
```

### Running with Coverage

Generate test coverage:

```bash
./vendor/bin/pest --coverage
```

## Test Structure

The test suite is organized as follows:

```
tests/
├── Feature/          # Integration tests
│   ├── Database/     # Database integration tests
│   ├── FacadeTest.php
│   ├── HelperTest.php
│   └── ToonManagerTest.php
├── Unit/             # Unit tests
│   ├── Cache/        # Cache tests
│   ├── Converters/   # Converter tests
│   ├── Database/     # Database converter tests
│   ├── Encoding/     # Encoding strategy tests
│   ├── Exceptions/   # Exception tests
│   ├── Factories/    # Factory tests
│   ├── Llm/          # LLM feature tests
│   ├── Parsing/      # Parsing strategy tests
│   ├── Validation/   # Validation tests
│   └── ToonHelperTest.php
└── TestCase.php      # Base test case
```

## Writing Tests

### Basic Test Example

```php
use LaravelPlus\Toon\Facades\Toon;

test('encodes simple array to TOON', function () {
    $data = ['name' => 'Alice', 'age' => 30];
    $toon = Toon::encode($data);
    
    expect($toon)->toContain('name: Alice');
    expect($toon)->toContain('age: 30');
});
```

### Round-Trip Test

Test that encoding and decoding preserves data:

```php
test('round-trip encoding preserves data', function () {
    $original = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];
    
    $toon = Toon::encode($original);
    $decoded = Toon::decode($toon);
    
    expect($decoded)->toBe($original);
});
```

### Database Test

Test database integration:

```php
use App\Models\User;
use LaravelPlus\Toon\Facades\Toon;

test('converts Eloquent model to TOON', function () {
    $user = User::factory()->create();
    $toon = Toon::fromEloquent($user);
    
    expect($toon)->toBeString();
    expect($toon)->toContain('id:');
});
```

### Validation Test

Test validation:

```php
test('validates TOON string', function () {
    $validToon = "users[1]{id,name}:\n  1,Alice";
    $validation = Toon::validate($validToon);
    
    expect($validation['valid'])->toBeTrue();
    expect($validation['errors'])->toBeEmpty();
});

test('detects invalid TOON string', function () {
    $invalidToon = "users[1]{id,name}:\n  1"; // Missing field
    $validation = Toon::validate($invalidToon);
    
    expect($validation['valid'])->toBeFalse();
    expect($validation['errors'])->not->toBeEmpty();
});
```

### Format Converter Test

Test format conversion:

```php
test('converts TOON to JSON', function () {
    $toon = "users[1]{id,name}:\n  1,Alice";
    $json = Toon::toJson($toon);
    
    expect($json)->toBeString();
    expect(json_decode($json, true))->toBeArray();
});
```

## Testing Custom Code

### Testing Custom Encoding Strategy

```php
use LaravelPlus\Toon\Encoding\Strategies\CustomEncodingStrategy;

test('custom encoding strategy works', function () {
    $strategy = new CustomEncodingStrategy();
    $data = ['_type' => 'custom', 'value' => 'test'];
    
    expect($strategy->canEncode($data))->toBeTrue();
    
    $toon = $strategy->encode($data);
    expect($toon)->toBeString();
});
```

### Testing Custom Converter

```php
use LaravelPlus\Toon\Converters\CustomFormatConverter;

test('custom converter works', function () {
    $converter = new CustomFormatConverter();
    $toon = "users[1]{id,name}:\n  1,Alice";
    
    $customFormat = $converter->toFormat($toon);
    expect($customFormat)->toBeString();
    
    $backToToon = $converter->fromFormat($customFormat);
    expect($backToToon)->toBe($toon);
});
```

### Testing Custom Validator

```php
use LaravelPlus\Toon\Validation\Handlers\CustomValidator;

test('custom validator works', function () {
    $validator = new CustomValidator();
    $toon = "users[1]{id,name}:\n  1,Alice";
    
    $result = $validator->handle($toon);
    expect($result)->toHaveKey('valid');
    expect($result)->toHaveKey('errors');
});
```

## Test Helpers

### Creating Test Data

```php
function createTestUsers(int $count = 3): array
{
    return array_map(fn($i) => [
        'id' => $i,
        'name' => "User {$i}",
        'email' => "user{$i}@example.com",
    ], range(1, $count));
}

test('encodes multiple users', function () {
    $users = createTestUsers(5);
    $toon = Toon::encode(['users' => $users]);
    
    expect($toon)->toContain('users[5]');
});
```

### Asserting TOON Structure

```php
function assertToonHasKey(string $toon, string $key): void
{
    expect($toon)->toContain("{$key}:");
}

test('TOON contains expected keys', function () {
    $toon = Toon::encode(['name' => 'Alice', 'age' => 30]);
    
    assertToonHasKey($toon, 'name');
    assertToonHasKey($toon, 'age');
});
```

## Code Quality Tools

### Rector

The package uses Rector for automated refactoring.

#### Analyze Code

```bash
./vendor/bin/rector process src --dry-run
```

#### Apply Refactorings

```bash
./vendor/bin/rector process src
```

#### Configure Rector

Rector configuration is in `rector.php`:

```php
<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
    ])
    ->withPhpSets(php84: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
    );
```

### PHPStan

Run static analysis:

```bash
./vendor/bin/phpstan analyse src
```

### Code Style

The package follows PSR-12 coding standards. Check code style:

```bash
./vendor/bin/php-cs-fixer fix --dry-run src
```

Fix code style:

```bash
./vendor/bin/php-cs-fixer fix src
```

## Continuous Integration

### GitHub Actions Example

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v3
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'
          
      - name: Install Dependencies
        run: composer install
        
      - name: Run Tests
        run: ./vendor/bin/pest
```

## Test Coverage

### Coverage Goals

Aim for high test coverage:

- Unit tests: 80%+ coverage
- Feature tests: Critical paths covered
- Edge cases: All edge cases tested

### Generating Coverage Report

```bash
./vendor/bin/pest --coverage --min=80
```

### Viewing Coverage

Coverage reports are generated in `coverage/` directory. Open `coverage/index.html` in a browser.

## Best Practices

### 1. Test All Public Methods

Ensure all public methods have tests:

```php
test('all public methods are tested', function () {
    // Test encode
    // Test decode
    // Test fromEloquent
    // etc.
});
```

### 2. Test Edge Cases

Test edge cases:

```php
test('handles empty array', function () {
    $toon = Toon::encode([]);
    expect($toon)->toBe('');
});

test('handles null values', function () {
    $toon = Toon::encode(['value' => null]);
    expect($toon)->toContain('value: null');
});
```

### 3. Test Error Cases

Test error handling:

```php
test('throws exception on invalid data', function () {
    expect(fn() => Toon::encode('not an array'))
        ->toThrow(\TypeError::class);
});
```

### 4. Use Descriptive Test Names

Use clear, descriptive test names:

```php
// Good
test('encodes tabular array with correct field order', function () {
    // ...
});

// Less clear
test('test1', function () {
    // ...
});
```

### 5. Keep Tests Fast

Keep tests fast and focused:

```php
// Good - fast, focused test
test('encodes simple array', function () {
    $toon = Toon::encode(['key' => 'value']);
    expect($toon)->toBeString();
});

// Less ideal - slow, complex test
test('encodes everything', function () {
    // Complex setup and assertions
});
```

## Debugging Tests

### Debugging with Pest

Use `dd()` or `dump()` in tests:

```php
test('debugging test', function () {
    $toon = Toon::encode($data);
    dump($toon); // Output TOON string
    // ...
});
```

### Running Single Test

Run a single test for debugging:

```bash
./vendor/bin/pest --filter="test name"
```

### Verbose Output

Get verbose test output:

```bash
./vendor/bin/pest -v
```

## Next Steps

- [Examples](12-examples.md) - See usage examples
- [API Reference](09-api-reference.md) - Complete API documentation
- [Architecture](10-architecture.md) - Understanding the codebase


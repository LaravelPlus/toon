# Validation

The Laravel TOON package includes a comprehensive validation system to ensure TOON strings are correctly formatted and structurally valid.

## Validation System Overview

The validation system uses the Chain of Responsibility pattern, where multiple validators check different aspects of the TOON string:

1. **SyntaxValidator** - Validates basic TOON syntax
2. **ArrayLengthValidator** - Validates array length declarations
3. **FieldCountValidator** - Validates field counts in tabular arrays
4. **StructureValidator** - Validates overall structure

Each validator processes the TOON string and either passes to the next validator or returns errors.

## Basic Validation

### Validate TOON String

Validate a TOON string:

```php
use LaravelPlus\Toon\Facades\Toon;

$validation = Toon::validate($toon);

if ($validation['valid']) {
    // TOON is valid
    echo "Valid TOON string";
} else {
    // Handle errors
    foreach ($validation['errors'] as $error) {
        echo "Error: {$error}\n";
    }
}
```

### Validation Result Structure

The validation result is an array with:

- `valid` (bool) - Whether the TOON string is valid
- `errors` (array) - Array of error messages

```php
[
    'valid' => true,
    'errors' => [],
]

// Or with errors:
[
    'valid' => false,
    'errors' => [
        'Array length mismatch for table: declared 2, found 3',
        'Field count mismatch in row 1: expected 3, found 2',
    ],
]
```

## Validation Handlers

### Syntax Validator

The `SyntaxValidator` checks basic TOON syntax:

- Valid key-value syntax
- Proper array declarations
- Correct use of colons and commas
- Valid indentation

**Example errors:**
- "Invalid syntax: missing colon after key"
- "Invalid array declaration: malformed [N] syntax"
- "Invalid tabular array declaration: malformed {fields} syntax"

### Array Length Validator

The `ArrayLengthValidator` checks that array length declarations match actual counts:

```php
// This would fail validation:
users[2]{id,name}:
  1,Alice
  2,Bob
  3,Charlie  // Extra row - declared 2 but found 3
```

**Configuration:**

Enable/disable in `config/toon.php`:

```php
'llm' => [
    'validate_array_lengths' => true,
],
```

**Example errors:**
- "Array length mismatch for table: declared 2, found 3"
- "Array length mismatch for inline array: declared 5, found 4"

### Field Count Validator

The `FieldCountValidator` checks that tabular array rows have the correct number of fields:

```php
// This would fail validation:
users[2]{id,name,role}:
  1,Alice  // Missing 'role' field - expected 3, found 2
  2,Bob,user,extra  // Extra field - expected 3, found 4
```

**Configuration:**

Enable/disable in `config/toon.php`:

```php
'llm' => [
    'validate_field_counts' => true,
],
```

**Example errors:**
- "Field count mismatch in row 1: expected 3, found 2"
- "Field count mismatch in row 2: expected 3, found 4"

### Structure Validator

The `StructureValidator` checks overall structure:

- Proper nesting
- Consistent indentation
- Valid key names
- Proper object structure

**Example errors:**
- "Invalid nesting: unexpected indentation level"
- "Invalid structure: missing closing for object"

## LLM Response Validation

When decoding LLM responses, always validate:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $data = $result['data'];
    // Use the data
} else {
    // Handle validation errors
    foreach ($result['errors'] as $error) {
        \Log::error('TOON validation error', ['error' => $error]);
    }
    
    // Optionally try to fix
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $result = Toon::fromLlmWithValidation($fixed);
}
```

## Validation Chain

The validation chain processes validators in order:

```
SyntaxValidator
  -> ArrayLengthValidator
    -> FieldCountValidator
      -> StructureValidator
```

If any validator finds errors, the chain stops and returns the errors. Only if all validators pass does validation succeed.

## Custom Validators

Create custom validation handlers:

```php
use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;

class CustomValidator implements ValidationHandlerInterface
{
    private ?ValidationHandlerInterface $nextHandler = null;

    public function setNext(ValidationHandlerInterface $handler): ValidationHandlerInterface
    {
        $this->nextHandler = $handler;
        return $handler;
    }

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

### Adding Custom Validators to Chain

Extend the `ValidationChain` class:

```php
use LaravelPlus\Toon\Validation\ValidationChain;

class CustomValidationChain extends ValidationChain
{
    public function __construct()
    {
        parent::__construct();
        
        // Add custom validator
        $this->firstHandler
            ->setNext(new CustomValidator())
            ->setNext(new AnotherCustomValidator());
    }
}
```

## Validation Configuration

### Enable/Disable Validators

Configure validation in `config/toon.php`:

```php
'llm' => [
    'validate_array_lengths' => true,   // Enable array length validation
    'validate_field_counts' => true,    // Enable field count validation
],
```

### Per-Operation Validation

Validation is automatically applied when:

- Using `Toon::fromLlmWithValidation()`
- Using `Toon::validate()`
- Using `ToonDecoder::decodeWithValidation()`

Regular `decode()` operations do not validate (for performance).

## Common Validation Errors

### Array Length Mismatch

**Error:** "Array length mismatch for table: declared 2, found 3"

**Cause:** The `[N]` declaration doesn't match the actual number of rows.

**Fix:** Update the declaration or add/remove rows to match.

### Field Count Mismatch

**Error:** "Field count mismatch in row 1: expected 3, found 2"

**Cause:** A tabular array row has a different number of fields than declared.

**Fix:** Ensure all rows have the correct number of comma-separated values.

### Syntax Error

**Error:** "Invalid syntax: missing colon after key"

**Cause:** Malformed TOON syntax.

**Fix:** Check TOON syntax rules and correct the format.

### Structure Error

**Error:** "Invalid nesting: unexpected indentation level"

**Cause:** Incorrect indentation or nesting structure.

**Fix:** Ensure consistent indentation (typically 2 spaces per level).

## Best Practices

### 1. Always Validate LLM Responses

Never trust LLM responses without validation:

```php
// Good
$result = Toon::fromLlmWithValidation($llmResponse);
if ($result['valid']) {
    $data = $result['data'];
}

// Bad - no validation
$data = Toon::fromLlm($llmResponse);
```

### 2. Log Validation Errors

Log validation errors for debugging:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if (!$result['valid']) {
    \Log::error('TOON validation failed', [
        'errors' => $result['errors'],
        'toon' => $llmResponse,
    ]);
}
```

### 3. Attempt to Fix Errors

Use the decoder's fix method for common issues:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if (!$result['valid']) {
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $result = Toon::fromLlmWithValidation($fixed);
}
```

### 4. Validate Before Storing

Validate TOON strings before storing or processing:

```php
$validation = Toon::validate($toon);

if ($validation['valid']) {
    // Safe to store or process
    file_put_contents('data.toon', $toon);
} else {
    // Handle errors
    throw new \Exception('Invalid TOON format');
}
```

### 5. Disable Validation for Trusted Sources

For trusted sources, you can skip validation for performance:

```php
// Skip validation for trusted sources
$data = Toon::decode($toon); // No validation

// Always validate for untrusted sources
$result = Toon::fromLlmWithValidation($llmResponse); // With validation
```

## Performance Considerations

Validation adds overhead:

- **Syntax validation**: Minimal overhead
- **Array length validation**: Moderate overhead (requires counting)
- **Field count validation**: Moderate overhead (requires parsing rows)
- **Structure validation**: Minimal overhead

For high-performance scenarios:

- Disable validation for trusted sources
- Validate only when necessary
- Cache validation results if the same TOON is validated multiple times

## Next Steps

- [LLM Support](06-llm-support.md) - Using validation with LLMs
- [Advanced Usage](08-advanced-usage.md) - Custom validators
- [Troubleshooting](13-troubleshooting.md) - Common validation issues


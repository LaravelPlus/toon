# LLM Support

The Laravel TOON package provides specialized features for working with Large Language Models (LLMs), including optimized encoding, response decoding with validation, and prompt building.

## LLM-Optimized Encoding

### Basic LLM Encoding

Encode data specifically optimized for LLM prompts:

```php
use LaravelPlus\Toon\Facades\Toon;

$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'score' => 95],
        ['id' => 2, 'name' => 'Bob', 'score' => 87],
    ],
];

$toon = Toon::forLlm($data);
```

The `forLlm()` method uses the same encoding as `encode()`, but is optimized for LLM consumption with validation metadata support.

### Encoding with Metadata

Get encoding with validation metadata:

```php
use LaravelPlus\Toon\Llm\ToonEncoder;

$encoder = new ToonEncoder();
$result = $encoder->encodeWithMetadata($data);

// $result contains:
// [
//     'toon' => '...',
//     'metadata' => [
//         'array_count' => 2,
//         'field_counts' => ['users' => 3],
//     ],
// ]
```

## Decoding LLM Responses

### Basic Decoding

Decode TOON format from LLM responses:

```php
$llmResponse = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$data = Toon::fromLlm($llmResponse);
```

### Decoding with Validation

Validate LLM responses during decoding:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $data = $result['data'];
    // Use the data
} else {
    foreach ($result['errors'] as $error) {
        echo "Error: {$error}\n";
    }
}
```

The validation checks:
- Array length declarations match actual counts
- Field counts in tabular arrays are correct
- Structure is valid
- Syntax is correct

### Fixing Common Issues

The decoder can attempt to fix common formatting issues:

```php
use LaravelPlus\Toon\Llm\ToonDecoder;

$decoder = new ToonDecoder();
$fixed = $decoder->fix($malformedToon);
$data = $decoder->decode($fixed);
```

Common fixes include:
- Removing extra whitespace
- Fixing trailing commas
- Adding missing colons

## Prompt Builder

The prompt builder helps construct LLM prompts with TOON data.

### Basic Prompt

Build a custom prompt:

```php
$prompt = Toon::prompt()
    ->system('You are a data analyst.')
    ->user('Analyze the user data and identify trends.')
    ->withData([
        'users' => User::all()->toArray(),
    ])
    ->build();
```

### With Instructions

Include TOON format instructions:

```php
$prompt = Toon::prompt()
    ->system('You are helpful')
    ->user('Analyze this data')
    ->withData($data)
    ->withInstructions(true) // Include TOON format instructions
    ->build();
```

### Without Instructions

Exclude format instructions:

```php
$prompt = Toon::prompt()
    ->system('You are helpful')
    ->user('Analyze this data')
    ->withData($data)
    ->withInstructions(false) // Don't include instructions
    ->build();
```

## Pre-Built Prompt Types

### Analysis Prompt

Build a prompt for data analysis:

```php
$prompt = Toon::prompt()->forAnalysis(
    'What trends do you see in the user data?',
    ['users' => User::all()->toArray()]
);
```

This creates a prompt with:
- System message: "You are a data analyst..."
- User question
- Data in TOON format
- Format instructions

### Transformation Prompt

Build a prompt for data transformation:

```php
$prompt = Toon::prompt()->forTransformation(
    'Convert all names to uppercase and add a status field set to "active"',
    ['users' => User::all()->toArray()]
);
```

This creates a prompt with:
- System message: "You are a data transformation assistant..."
- Transformation instructions
- Data in TOON format
- Format instructions

### Extraction Prompt

Build a prompt for data extraction:

```php
$prompt = Toon::prompt()->forExtraction(
    'Extract all email addresses from the user data',
    ['users' => User::all()->toArray()]
);
```

This creates a prompt with:
- System message: "You are a data extraction assistant..."
- Extraction question
- Data in TOON format
- Format instructions

## Custom Prompts

Build completely custom prompts:

```php
$prompt = Toon::prompt()
    ->system('You are an expert in user behavior analysis.')
    ->user('Based on the provided user data, identify the top 3 most active users and explain why they are active.')
    ->withData([
        'users' => User::with('activity')->get()->toArray(),
    ])
    ->withInstructions(true)
    ->build();
```

## Validation

### Validate TOON Strings

Validate TOON format before using it:

```php
$validation = Toon::validate($toon);

if ($validation['valid']) {
    // TOON is valid
    $data = Toon::decode($toon);
} else {
    foreach ($validation['errors'] as $error) {
        echo "Validation error: {$error}\n";
    }
}
```

### Validation Checks

The validation system checks:

1. **Syntax Validation**: Basic TOON syntax is correct
2. **Array Length Validation**: `[N]` declarations match actual counts
3. **Field Count Validation**: Tabular array rows have correct field counts
4. **Structure Validation**: Overall structure is valid

See [Validation Documentation](11-validation.md) for details.

## Error Handling

### Handling Decoding Errors

```php
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

try {
    $data = Toon::fromLlm($llmResponse);
} catch (ToonDecodingException $e) {
    // Handle decoding error
    echo "Failed to decode: " . $e->getMessage();
    
    // Try to fix and decode again
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $data = $decoder->decode($fixed);
}
```

### Handling Validation Errors

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if (!$result['valid']) {
    // Log errors
    \Log::error('TOON validation failed', [
        'errors' => $result['errors'],
        'response' => $llmResponse,
    ]);
    
    // Try to fix
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $result = Toon::fromLlmWithValidation($fixed);
}
```

## Integration Examples

### OpenAI API Integration

```php
use OpenAI\Laravel\Facades\OpenAI;
use LaravelPlus\Toon\Facades\Toon;

$data = ['users' => User::all()->toArray()];

$prompt = Toon::prompt()
    ->system('You are a data analyst')
    ->user('Analyze this user data')
    ->withData($data)
    ->build();

$response = OpenAI::chat()->create([
    'model' => 'gpt-4',
    'messages' => [
        ['role' => 'system', 'content' => $prompt],
    ],
]);

$llmResponse = $response->choices[0]->message->content;
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $analyzedData = $result['data'];
    // Use analyzed data
}
```

### Anthropic Claude Integration

```php
use Anthropic\Anthropic;
use LaravelPlus\Toon\Facades\Toon;

$client = new Anthropic(apiKey: env('ANTHROPIC_API_KEY'));

$data = ['users' => User::all()->toArray()];

$prompt = Toon::prompt()
    ->system('You are a helpful assistant')
    ->user('Extract key insights from this data')
    ->withData($data)
    ->build();

$response = $client->messages()->create([
    'model' => 'claude-3-opus-20240229',
    'max_tokens' => 1024,
    'messages' => [
        ['role' => 'user', 'content' => $prompt],
    ],
]);

$llmResponse = $response->content[0]->text;
$result = Toon::fromLlmWithValidation($llmResponse);
```

### Custom LLM Integration

```php
use LaravelPlus\Toon\Facades\Toon;

function callCustomLLM(string $prompt): string
{
    // Your LLM API call
    return $response;
}

$data = ['users' => User::all()->toArray()];

$prompt = Toon::prompt()
    ->system('You are helpful')
    ->user('Process this data')
    ->withData($data)
    ->build();

$llmResponse = callCustomLLM($prompt);
$result = Toon::fromLlmWithValidation($llmResponse);
```

## Best Practices

### 1. Always Validate LLM Responses

Never trust LLM responses without validation:

```php
// Good
$result = Toon::fromLlmWithValidation($llmResponse);
if ($result['valid']) {
    $data = $result['data'];
}

// Bad
$data = Toon::fromLlm($llmResponse); // No validation
```

### 2. Use Appropriate Prompt Types

Use pre-built prompt types when they fit your use case:

```php
// Good - uses appropriate prompt type
$prompt = Toon::prompt()->forAnalysis($question, $data);

// Less ideal - custom prompt when pre-built exists
$prompt = Toon::prompt()
    ->system('You are a data analyst...')
    ->user($question)
    ->withData($data)
    ->build();
```

### 3. Include Format Instructions

Include TOON format instructions unless the LLM is already familiar:

```php
// Good - includes instructions
$prompt = Toon::prompt()
    ->withInstructions(true)
    ->withData($data)
    ->build();

// Only exclude if LLM already knows TOON format
$prompt = Toon::prompt()
    ->withInstructions(false)
    ->withData($data)
    ->build();
```

### 4. Handle Errors Gracefully

Always handle errors and attempt fixes:

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if (!$result['valid']) {
    // Try to fix
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $result = Toon::fromLlmWithValidation($fixed);
    
    if (!$result['valid']) {
        // Log and handle error
        \Log::error('Failed to decode LLM response', [
            'errors' => $result['errors'],
        ]);
    }
}
```

### 5. Cache Encoded Data

Cache encoded data for frequently used prompts:

```php
// Cache for 1 hour
$toon = Toon::forLlm($data, ttl: 3600);
```

## Token Efficiency

TOON format significantly reduces token count:

- **JSON**: ~150 tokens for 10 user records
- **TOON**: ~50 tokens for 10 user records
- **Savings**: ~67% reduction

This directly translates to cost savings when using LLM APIs that charge per token.

## Next Steps

- [Validation](11-validation.md) - Detailed validation documentation
- [Format Converters](07-format-converters.md) - Converting LLM responses
- [Advanced Usage](08-advanced-usage.md) - Custom LLM integrations
- [API Reference](09-api-reference.md) - Complete API documentation


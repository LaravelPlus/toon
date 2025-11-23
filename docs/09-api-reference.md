# API Reference

Complete API documentation for all classes and methods in the Laravel TOON package.

## Toon Facade

The `Toon` facade provides static access to all TOON operations.

### Methods

#### `encode(array $data, ?int $ttl = null): string`

Encode an array to TOON format.

**Parameters:**
- `$data` (array): The data to encode
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::encode(['users' => [['id' => 1, 'name' => 'Alice']]]);
```

#### `decode(string $toon, ?int $ttl = null): array`

Decode TOON format to an array.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** array - Decoded data

**Example:**
```php
$data = Toon::decode("users[1]{id,name}:\n  1,Alice");
```

#### `fromEloquent(Model $model, ?array $relations = null, ?int $ttl = null): string`

Convert an Eloquent model to TOON format.

**Parameters:**
- `$model` (Model): Eloquent model instance
- `$relations` (array|null): Optional array of relationship names to include
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromEloquent($user, ['posts', 'comments']);
```

#### `fromEloquentCollection(EloquentCollection $collection, ?array $relations = null, ?int $ttl = null): string`

Convert an Eloquent collection to TOON format.

**Parameters:**
- `$collection` (EloquentCollection): Eloquent collection
- `$relations` (array|null): Optional array of relationship names to include
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromEloquentCollection($users, ['profile']);
```

#### `fromQueryBuilder(Builder|QueryBuilder $query, ?array $columns = null, ?int $ttl = null): string`

Convert Query Builder results to TOON format.

**Parameters:**
- `$query` (Builder|QueryBuilder): Query builder instance
- `$columns` (array|null): Optional array of column names to select
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromQueryBuilder(User::query(), ['id', 'name', 'email']);
```

#### `fromCollection(Collection $collection): string`

Convert a Laravel Collection to TOON format.

**Parameters:**
- `$collection` (Collection): Laravel collection

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromCollection(collect([['id' => 1, 'name' => 'Alice']]));
```

#### `forLlm(array $data, ?int $ttl = null): string`

Encode data specifically for LLM prompts.

**Parameters:**
- `$data` (array): The data to encode
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::forLlm(['users' => User::all()->toArray()]);
```

#### `fromLlm(string $toon): array`

Decode LLM response from TOON format.

**Parameters:**
- `$toon` (string): TOON formatted string from LLM

**Returns:** array - Decoded data

**Example:**
```php
$data = Toon::fromLlm($llmResponse);
```

#### `fromLlmWithValidation(string $toon): array`

Decode LLM response with validation.

**Parameters:**
- `$toon` (string): TOON formatted string from LLM

**Returns:** array - Array with keys: `data`, `valid`, `errors`

**Example:**
```php
$result = Toon::fromLlmWithValidation($llmResponse);
if ($result['valid']) {
    $data = $result['data'];
}
```

#### `validate(string $toon): array`

Validate a TOON string.

**Parameters:**
- `$toon` (string): TOON formatted string to validate

**Returns:** array - Array with keys: `valid` (bool), `errors` (array)

**Example:**
```php
$validation = Toon::validate($toon);
if (!$validation['valid']) {
    foreach ($validation['errors'] as $error) {
        echo $error;
    }
}
```

#### `prompt(): PromptBuilder`

Create a new prompt builder instance.

**Returns:** PromptBuilder - Prompt builder instance

**Example:**
```php
$prompt = Toon::prompt()
    ->system('You are helpful')
    ->user('Analyze this data')
    ->withData($data)
    ->build();
```

#### `toJson(string $toon, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE, ?int $ttl = null): string`

Convert TOON format to JSON.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$flags` (int): JSON encoding flags
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - JSON string

**Example:**
```php
$json = Toon::toJson($toon, JSON_PRETTY_PRINT);
```

#### `fromJson(string $json, int $depth = 512): string`

Convert JSON to TOON format.

**Parameters:**
- `$json` (string): JSON string
- `$depth` (int): Maximum depth for JSON parsing

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromJson($json);
```

#### `toXml(string $toon, string $rootElement = 'root', string $version = '1.0', string $encoding = 'UTF-8', ?int $ttl = null): string`

Convert TOON format to XML.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$rootElement` (string): Root element name
- `$version` (string): XML version
- `$encoding` (string): XML encoding
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - XML string

**Example:**
```php
$xml = Toon::toXml($toon, rootElement: 'data');
```

#### `fromXml(string $xml, ?int $ttl = null): string`

Convert XML to TOON format.

**Parameters:**
- `$xml` (string): XML string
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromXml($xml);
```

#### `toYaml(string $toon, int $inline = 2, int $indent = 2, int $flags = 0, ?int $ttl = null): string`

Convert TOON format to YAML.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$inline` (int): Inline level
- `$indent` (int): Indentation level
- `$flags` (int): YAML flags
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - YAML string

**Example:**
```php
$yaml = Toon::toYaml($toon, inline: 2, indent: 2);
```

#### `fromYaml(string $yaml, int $flags = 0, ?int $ttl = null): string`

Convert YAML to TOON format.

**Parameters:**
- `$yaml` (string): YAML string
- `$flags` (int): YAML flags
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromYaml($yaml);
```

#### `toCsv(string $toon, string $delimiter = ',', string $enclosure = '"', string $escape = '\\', bool $includeHeaders = true, ?int $ttl = null): string`

Convert TOON format to CSV.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$delimiter` (string): CSV delimiter
- `$enclosure` (string): CSV enclosure character
- `$escape` (string): CSV escape character
- `$includeHeaders` (bool): Whether to include headers
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - CSV string

**Example:**
```php
$csv = Toon::toCsv($toon, delimiter: ',', includeHeaders: true);
```

#### `fromCsv(string $csv, string $delimiter = ',', string $enclosure = '"', string $escape = '\\'): string`

Convert CSV to TOON format.

**Parameters:**
- `$csv` (string): CSV string
- `$delimiter` (string): CSV delimiter
- `$enclosure` (string): CSV enclosure character
- `$escape` (string): CSV escape character

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromCsv($csv);
```

#### `toXlsx(string $toon, bool $includeHeaders = true, string $sheetName = 'Sheet1', ?int $ttl = null): string`

Convert TOON format to XLSX. Returns base64 encoded XLSX content.

**Parameters:**
- `$toon` (string): TOON formatted string
- `$includeHeaders` (bool): Whether to include headers
- `$sheetName` (string): Sheet name
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - Base64 encoded XLSX content

**Example:**
```php
$xlsx = Toon::toXlsx($toon, includeHeaders: true, sheetName: 'Users');
file_put_contents('users.xlsx', base64_decode($xlsx));
```

#### `fromXlsx(string $xlsxPath, ?string $sheetName = null, ?int $ttl = null): string`

Convert XLSX file to TOON format.

**Parameters:**
- `$xlsxPath` (string): Path to XLSX file or base64 encoded content
- `$sheetName` (string|null): Optional sheet name to read
- `$ttl` (int|null): Optional cache TTL in seconds

**Returns:** string - TOON formatted string

**Example:**
```php
$toon = Toon::fromXlsx('users.xlsx', sheetName: 'Sheet1');
```

#### `clearCache(): bool`

Clear all TOON cache entries.

**Returns:** bool - Success status

**Example:**
```php
Toon::clearCache();
```

#### `forgetCache(string $key): bool`

Clear cache for specific key.

**Parameters:**
- `$key` (string): Cache key to forget

**Returns:** bool - Success status

**Example:**
```php
Toon::forgetCache('toon:users:1');
```

#### `getCache(string $key, mixed $default = null): mixed`

Get cached value.

**Parameters:**
- `$key` (string): Cache key
- `$default` (mixed): Default value if not found

**Returns:** mixed - Cached value or default

**Example:**
```php
$cached = Toon::getCache('toon:users:1');
```

#### `putCache(string $key, mixed $value, ?int $ttl = null): bool`

Store value in cache.

**Parameters:**
- `$key` (string): Cache key
- `$value` (mixed): Value to cache
- `$ttl` (int|null): Time to live in seconds

**Returns:** bool - Success status

**Example:**
```php
Toon::putCache('toon:users:1', $toon, ttl: 3600);
```

#### `getCacheManager(): ToonCacheManager|null`

Get cache manager instance.

**Returns:** ToonCacheManager|null - Cache manager or null if disabled

**Example:**
```php
$cacheManager = Toon::getCacheManager();
```

## PromptBuilder

The `PromptBuilder` class helps construct LLM prompts with TOON data.

### Methods

#### `system(string $prompt): self`

Set the system prompt.

**Parameters:**
- `$prompt` (string): System prompt text

**Returns:** self - Fluent interface

**Example:**
```php
$builder = Toon::prompt()->system('You are a helpful assistant');
```

#### `user(string $prompt): self`

Set the user prompt.

**Parameters:**
- `$prompt` (string): User prompt text

**Returns:** self - Fluent interface

**Example:**
```php
$builder = Toon::prompt()->user('Analyze this data');
```

#### `withData(array $data): self`

Add data to include in TOON format.

**Parameters:**
- `$data` (array): Data to include

**Returns:** self - Fluent interface

**Example:**
```php
$builder = Toon::prompt()->withData(['users' => User::all()->toArray()]);
```

#### `withInstructions(bool $include = true): self`

Include TOON format instructions in the prompt.

**Parameters:**
- `$include` (bool): Whether to include instructions

**Returns:** self - Fluent interface

**Example:**
```php
$builder = Toon::prompt()->withInstructions(true);
```

#### `build(): string`

Build and return the complete prompt.

**Returns:** string - Complete prompt string

**Example:**
```php
$prompt = Toon::prompt()
    ->system('You are helpful')
    ->user('Analyze this')
    ->withData($data)
    ->build();
```

#### `forAnalysis(string $question, array $data): string`

Build a prompt for data analysis.

**Parameters:**
- `$question` (string): Analysis question
- `$data` (array): Data to analyze

**Returns:** string - Complete prompt

**Example:**
```php
$prompt = Toon::prompt()->forAnalysis('What trends do you see?', $data);
```

#### `forTransformation(string $instructions, array $data): string`

Build a prompt for data transformation.

**Parameters:**
- `$instructions` (string): Transformation instructions
- `$data` (array): Data to transform

**Returns:** string - Complete prompt

**Example:**
```php
$prompt = Toon::prompt()->forTransformation('Convert names to uppercase', $data);
```

#### `forExtraction(string $question, array $data): string`

Build a prompt for data extraction.

**Parameters:**
- `$question` (string): Extraction question
- `$data` (array): Data to extract from

**Returns:** string - Complete prompt

**Example:**
```php
$prompt = Toon::prompt()->forExtraction('Extract all email addresses', $data);
```

## Helper Function

The `toon()` helper function provides a fluent interface.

### Usage

```php
// Fluent style
$toon = toon($data)->encode();
$data = toon($toon)->decode();

// Direct style
$toon = toon()->encode($data);
$data = toon()->decode($toon);
```

All methods available on the `Toon` facade are also available through the helper function.

## Converter Classes

### JsonConverter

```php
use LaravelPlus\Toon\Converters\JsonConverter;

// TOON to JSON
$json = JsonConverter::toJson($toon, $flags);

// JSON to TOON
$toon = JsonConverter::fromJson($json, $depth);
```

### XmlConverter

```php
use LaravelPlus\Toon\Converters\XmlConverter;

// TOON to XML
$xml = XmlConverter::toXml($toon, $rootElement, $version, $encoding);

// XML to TOON
$toon = XmlConverter::fromXml($xml);
```

### YamlConverter

```php
use LaravelPlus\Toon\Converters\YamlConverter;

// TOON to YAML
$yaml = YamlConverter::toYaml($toon, $inline, $indent, $flags);

// YAML to TOON
$toon = YamlConverter::fromYaml($yaml, $flags);
```

### CsvConverter

```php
use LaravelPlus\Toon\Converters\CsvConverter;

// TOON to CSV
$csv = CsvConverter::toCsv($toon, $delimiter, $enclosure, $escape, $includeHeaders);

// CSV to TOON
$toon = CsvConverter::fromCsv($csv, $delimiter, $enclosure, $escape);
```

### XlsxConverter

```php
use LaravelPlus\Toon\Converters\XlsxConverter;

// TOON to XLSX
$xlsx = XlsxConverter::toXlsx($toon, $includeHeaders, $sheetName);

// XLSX to TOON
$toon = XlsxConverter::fromXlsx($xlsxPath, $sheetName);
```

## Database Converter Classes

### QueryBuilderToonConverter

```php
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

// Convert query to TOON
$toon = QueryBuilderToonConverter::toToon($query);

// Convert with specific columns
$toon = QueryBuilderToonConverter::toToonWithColumns($query, $columns);

// Chunked conversion
foreach (QueryBuilderToonConverter::toToonChunked($query, $chunkSize) as $chunkToon) {
    // Process chunk
}
```

## Interfaces

### ToonManagerInterface

Main interface for TOON operations. All methods from the `Toon` facade are available through this interface.

### EncodingStrategyInterface

Interface for encoding strategies.

### ParsingStrategyInterface

Interface for parsing strategies.

### FormatConverterInterface

Interface for format converters.

### DatabaseConverterInterface

Interface for database converters.

### LlmEncoderInterface

Interface for LLM-specific encoding.

### LlmDecoderInterface

Interface for LLM response decoding.

### PromptBuilderInterface

Interface for prompt building.

### ValidationHandlerInterface

Interface for validation handlers.

## Exceptions

### ToonEncodingException

Thrown when encoding fails.

```php
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

try {
    $toon = Toon::encode($data);
} catch (ToonEncodingException $e) {
    // Handle error
}
```

### ToonDecodingException

Thrown when decoding fails.

```php
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

try {
    $data = Toon::decode($toon);
} catch (ToonDecodingException $e) {
    // Handle error
}
```

## Next Steps

- [Architecture](10-architecture.md) - Understanding package structure
- [Examples](12-examples.md) - Usage examples
- [Troubleshooting](13-troubleshooting.md) - Common issues


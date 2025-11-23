# Examples

This document provides comprehensive real-world examples and common patterns for using the Laravel TOON package.

## Basic Examples

### Simple Encoding and Decoding

```php
use LaravelPlus\Toon\Facades\Toon;

$data = [
    'name' => 'Alice',
    'age' => 30,
    'active' => true,
];

$toon = Toon::encode($data);
// name: Alice
// age: 30
// active: true

$decoded = Toon::decode($toon);
// ['name' => 'Alice', 'age' => 30, 'active' => true]
```

### Array of Objects

```php
$data = [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com'],
        ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com'],
    ],
];

$toon = Toon::encode($data);
// users[2]{email,id,name}:
//   alice@example.com,1,Alice
//   bob@example.com,2,Bob
```

### Nested Structures

```php
$data = [
    'user' => [
        'name' => 'Alice',
        'profile' => [
            'bio' => 'Developer',
            'location' => 'New York',
            'skills' => ['PHP', 'Laravel', 'Vue'],
        ],
    ],
];

$toon = Toon::encode($data);
// user:
//   name: Alice
//   profile:
//     bio: Developer
//     location: New York
//     skills[3]: PHP,Laravel,Vue
```

## Database Examples

### Export Users to TOON

```php
use App\Models\User;
use LaravelPlus\Toon\Facades\Toon;

$users = User::with('profile')->get();
$toon = Toon::fromEloquentCollection($users, ['profile']);

// Save to file
file_put_contents('users_export.toon', $toon);
```

### API Endpoint with TOON Response

```php
use App\Models\Product;
use LaravelPlus\Toon\Facades\Toon;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $toon = Toon::fromEloquentCollection($products, ['category']);
        
        return response($toon, 200)
            ->header('Content-Type', 'text/plain');
    }
}
```

### Chunked Export for Large Datasets

```php
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;
use App\Models\User;

public function exportUsers()
{
    $file = fopen('users_export.toon', 'w');
    
    foreach (QueryBuilderToonConverter::toToonChunked(
        User::query(),
        chunkSize: 1000
    ) as $chunkToon) {
        fwrite($file, $chunkToon . "\n");
    }
    
    fclose($file);
}
```

### Filtered Query Export

```php
use App\Models\Order;

$orders = Order::where('status', 'completed')
    ->where('created_at', '>=', now()->subMonth())
    ->with('items')
    ->get();
    
$toon = Toon::fromEloquentCollection($orders, ['items']);
```

## LLM Integration Examples

### Basic LLM Prompt

```php
use LaravelPlus\Toon\Facades\Toon;
use App\Models\User;

$data = ['users' => User::all()->toArray()];

$prompt = Toon::prompt()
    ->system('You are a data analyst')
    ->user('Analyze the user data and identify trends')
    ->withData($data)
    ->build();

// Send to LLM API
$response = $llmApi->complete($prompt);
```

### LLM Response Validation

```php
use LaravelPlus\Toon\Facades\Toon;

$llmResponse = $llmApi->complete($prompt);
$result = Toon::fromLlmWithValidation($llmResponse);

if ($result['valid']) {
    $analyzedData = $result['data'];
    // Process analyzed data
} else {
    foreach ($result['errors'] as $error) {
        \Log::error('LLM response validation failed', ['error' => $error]);
    }
    
    // Try to fix
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($llmResponse);
    $result = Toon::fromLlmWithValidation($fixed);
}
```

### Pre-Built Analysis Prompt

```php
use LaravelPlus\Toon\Facades\Toon;

$prompt = Toon::prompt()->forAnalysis(
    'What are the most common user roles?',
    ['users' => User::all()->toArray()]
);

$response = $llmApi->complete($prompt);
```

### Data Transformation Prompt

```php
$prompt = Toon::prompt()->forTransformation(
    'Convert all email addresses to lowercase and add a domain field',
    ['users' => User::all()->toArray()]
);

$response = $llmApi->complete($prompt);
$result = Toon::fromLlmWithValidation($response);
```

## Format Conversion Examples

### Export to Multiple Formats

```php
use LaravelPlus\Toon\Facades\Toon;
use App\Models\User;

$users = User::all();
$toon = Toon::fromEloquentCollection($users);

// Export to all formats
file_put_contents('users.json', Toon::toJson($toon));
file_put_contents('users.xml', Toon::toXml($toon, rootElement: 'users'));
file_put_contents('users.yaml', Toon::toYaml($toon));
file_put_contents('users.csv', Toon::toCsv($toon));
file_put_contents('users.xlsx', base64_decode(Toon::toXlsx($toon)));
```

### Import from CSV

```php
use LaravelPlus\Toon\Facades\Toon;
use App\Models\User;

$csv = file_get_contents('users_import.csv');
$toon = Toon::fromCsv($csv);
$data = Toon::decode($toon);

foreach ($data['users'] ?? [] as $userData) {
    User::create($userData);
}
```

### Convert JSON API Response to TOON

```php
$jsonResponse = $httpClient->get('https://api.example.com/users')->body();
$toon = Toon::fromJson($jsonResponse);
$data = Toon::decode($toon);
```

## Caching Examples

### Cache Encoded Data

```php
use LaravelPlus\Toon\Facades\Toon;

// Cache for 1 hour
$toon = Toon::encode($data, ttl: 3600);

// Cache for 30 minutes
$toon = Toon::fromEloquent($user, null, 1800);
```

### Manual Cache Management

```php
// Store in cache
Toon::putCache('users:export', $toon, ttl: 7200);

// Retrieve from cache
$cached = Toon::getCache('users:export');

// Clear specific cache
Toon::forgetCache('users:export');

// Clear all TOON cache
Toon::clearCache();
```

## Complex Data Structures

### E-Commerce Order Data

```php
$order = [
    'order_id' => 'ORD-12345',
    'customer' => [
        'name' => 'Alice',
        'email' => 'alice@example.com',
        'address' => [
            'street' => '123 Main St',
            'city' => 'New York',
            'zip' => '10001',
        ],
    ],
    'items' => [
        ['product_id' => 1, 'name' => 'Widget', 'quantity' => 2, 'price' => 29.99],
        ['product_id' => 2, 'name' => 'Gadget', 'quantity' => 1, 'price' => 49.99],
    ],
    'total' => 109.97,
];

$toon = Toon::encode($order);
```

### Analytics Data

```php
$analytics = [
    'period' => '2024-01',
    'metrics' => [
        ['date' => '2024-01-01', 'visitors' => 1250, 'pageviews' => 3420],
        ['date' => '2024-01-02', 'visitors' => 1380, 'pageviews' => 3890],
        ['date' => '2024-01-03', 'visitors' => 1520, 'pageviews' => 4120],
    ],
    'summary' => [
        'total_visitors' => 4150,
        'total_pageviews' => 11430,
        'avg_daily_visitors' => 1383,
    ],
];

$toon = Toon::encode($analytics);
```

## Helper Function Examples

### Fluent Interface

```php
// Encode
$toon = toon($data)->encode();

// Decode
$data = toon($toon)->decode();

// Database operations
$toon = toon($user)->fromEloquent();
$toon = toon($users)->fromEloquentCollection(['profile']);

// Format conversion
$json = toon($toon)->toJson();
$xml = toon($toon)->toXml();
```

### Direct Style

```php
// Encode
$toon = toon()->encode($data);

// Decode
$data = toon()->decode($toon);

// Database operations
$toon = toon()->fromEloquent($user);
$toon = toon()->fromQueryBuilder($query);
```

## Service Class Examples

### Data Export Service

```php
use LaravelPlus\Toon\Contracts\ToonManagerInterface;

class DataExportService
{
    public function __construct(
        private ToonManagerInterface $toon
    ) {}

    public function exportUsers(): string
    {
        $users = User::with('profile')->get();
        return $this->toon->fromEloquentCollection($users, ['profile']);
    }

    public function exportToFile(string $filename): void
    {
        $toon = $this->exportUsers();
        file_put_contents($filename, $toon);
    }

    public function exportToJson(): string
    {
        $toon = $this->exportUsers();
        return $this->toon->toJson($toon);
    }
}
```

### LLM Analysis Service

```php
use LaravelPlus\Toon\Contracts\ToonManagerInterface;

class LlmAnalysisService
{
    public function __construct(
        private ToonManagerInterface $toon
    ) {}

    public function analyzeUsers(string $question): array
    {
        $data = ['users' => User::all()->toArray()];
        
        $prompt = $this->toon->prompt()
            ->forAnalysis($question, $data);
        
        $response = $this->callLlm($prompt);
        
        $result = $this->toon->fromLlmWithValidation($response);
        
        if (!$result['valid']) {
            throw new \Exception('Invalid LLM response: ' . implode(', ', $result['errors']));
        }
        
        return $result['data'];
    }

    private function callLlm(string $prompt): string
    {
        // Your LLM API call
        return $response;
    }
}
```

## Error Handling Examples

### Try-Catch for Encoding

```php
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

try {
    $toon = Toon::encode($data);
} catch (ToonEncodingException $e) {
    \Log::error('Encoding failed', [
        'error' => $e->getMessage(),
        'data' => $data,
    ]);
    throw $e;
}
```

### Try-Catch for Decoding

```php
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

try {
    $data = Toon::decode($toon);
} catch (ToonDecodingException $e) {
    \Log::error('Decoding failed', [
        'error' => $e->getMessage(),
        'toon' => $toon,
    ]);
    
    // Attempt to fix
    $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
    $fixed = $decoder->fix($toon);
    $data = Toon::decode($fixed);
}
```

## Validation Examples

### Validate Before Processing

```php
$validation = Toon::validate($toon);

if (!$validation['valid']) {
    foreach ($validation['errors'] as $error) {
        \Log::warning('TOON validation error', ['error' => $error]);
    }
    throw new \Exception('Invalid TOON format');
}

$data = Toon::decode($toon);
```

### Validate LLM Response

```php
$result = Toon::fromLlmWithValidation($llmResponse);

if (!$result['valid']) {
    // Log errors
    \Log::error('LLM response validation failed', [
        'errors' => $result['errors'],
        'response' => $llmResponse,
    ]);
    
    // Notify user or retry
    return response()->json([
        'error' => 'Invalid response format',
        'details' => $result['errors'],
    ], 422);
}

// Use validated data
$data = $result['data'];
```

## Real-World Use Cases

### Data Migration

```php
// Export from old system
$oldData = OldSystem::exportUsers();
$toon = Toon::encode($oldData);

// Import to new system
$data = Toon::decode($toon);
foreach ($data['users'] as $userData) {
    User::create($userData);
}
```

### API Integration

```php
// Send TOON data to external API
$toon = Toon::fromEloquentCollection($users);
$response = $httpClient->post('https://api.example.com/import', [
    'body' => $toon,
    'headers' => ['Content-Type' => 'text/plain'],
]);
```

### Report Generation

```php
// Generate report in TOON format
$report = [
    'period' => now()->format('Y-m'),
    'summary' => [
        'total_users' => User::count(),
        'active_users' => User::where('active', true)->count(),
    ],
    'users' => User::all()->toArray(),
];

$toon = Toon::encode($report);
file_put_contents("report_{$report['period']}.toon", $toon);
```

## Next Steps

- [Getting Started](03-getting-started.md) - Basic usage patterns
- [Database Integration](05-database-integration.md) - More database examples
- [LLM Support](06-llm-support.md) - More LLM examples
- [Troubleshooting](13-troubleshooting.md) - Common issues and solutions


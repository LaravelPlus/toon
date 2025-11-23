# Database Integration

The Laravel TOON package provides seamless integration with Laravel's database layer, including Eloquent models, Query Builder, and Collections.

## Eloquent Models

### Single Model

Convert a single Eloquent model to TOON format:

```php
use App\Models\User;
use LaravelPlus\Toon\Facades\Toon;

$user = User::find(1);
$toon = Toon::fromEloquent($user);
```

The model's attributes are automatically converted to TOON format. Hidden attributes and accessors are handled according to Laravel's model configuration.

### With Relationships

Include relationships when converting models:

```php
$user = User::with(['posts', 'comments'])->find(1);
$toon = Toon::fromEloquent($user, ['posts', 'comments']);
```

Or load relationships separately:

```php
$user = User::find(1);
$toon = Toon::fromEloquent($user, ['profile', 'settings']);
```

**Note:** Relationships must be loaded before conversion. Use `with()` or `load()` to eager load relationships.

### Using Helper Function

```php
use App\Models\User;

$user = User::find(1);

// Fluent style
$toon = toon($user)->fromEloquent();

// With relationships
$toon = toon($user)->fromEloquent(['posts', 'comments']);

// Direct style
$toon = toon()->fromEloquent($user);
```

## Eloquent Collections

### Basic Collection Conversion

Convert an Eloquent collection to TOON format:

```php
use App\Models\User;

$users = User::all();
$toon = Toon::fromEloquentCollection($users);
```

### With Relationships

Include relationships for all models in the collection:

```php
$users = User::with('profile')->get();
$toon = Toon::fromEloquentCollection($users, ['profile']);
```

### Filtered Collections

Convert filtered collections:

```php
$activeUsers = User::where('active', true)->get();
$toon = Toon::fromEloquentCollection($activeUsers);
```

### Using Helper Function

```php
$users = User::all();

// Fluent style
$toon = toon($users)->fromEloquentCollection();

// With relationships
$toon = toon($users)->fromEloquentCollection(['profile']);

// Direct style
$toon = toon()->fromEloquentCollection($users);
```

## Query Builder

### Basic Query

Convert Query Builder results to TOON:

```php
use Illuminate\Support\Facades\DB;

$toon = Toon::fromQueryBuilder(
    DB::table('users')->where('active', true)
);
```

### Eloquent Query Builder

Use with Eloquent query builder:

```php
use App\Models\User;

$toon = Toon::fromQueryBuilder(
    User::query()->where('active', true)
);
```

### Specific Columns

Select specific columns:

```php
$toon = Toon::fromQueryBuilder(
    User::query(),
    ['id', 'name', 'email']
);
```

### Complex Queries

Handle complex queries with joins, subqueries, etc.:

```php
$toon = Toon::fromQueryBuilder(
    User::query()
        ->join('profiles', 'users.id', '=', 'profiles.user_id')
        ->where('users.active', true)
        ->select('users.*', 'profiles.bio')
);
```

### Using Helper Function

```php
$query = User::query()->where('active', true);

// Fluent style
$toon = toon($query)->fromQueryBuilder();

// With columns
$toon = toon($query)->fromQueryBuilder(['id', 'name']);

// Direct style
$toon = toon()->fromQueryBuilder($query);
```

## Chunked Processing

For large datasets, use chunked processing to avoid memory issues:

```php
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 1000
) as $chunkToon) {
    // Process each chunk
    echo $chunkToon;
    // Or save to file, send to API, etc.
}
```

### Custom Chunk Size

Adjust chunk size based on your needs:

```php
// Smaller chunks for memory-constrained environments
foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 100
) as $chunkToon) {
    // Process chunk
}

// Larger chunks for better performance
foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 5000
) as $chunkToon) {
    // Process chunk
}
```

## Laravel Collections

Convert Laravel Collections (not Eloquent collections) to TOON:

```php
use Illuminate\Support\Collection;
use LaravelPlus\Toon\Facades\Toon;

$collection = collect([
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2, 'name' => 'Bob'],
]);

$toon = Toon::fromCollection($collection);
```

### Using Helper Function

```php
$collection = collect([...]);

// Fluent style
$toon = toon($collection)->fromCollection();

// Direct style
$toon = toon()->fromCollection($collection);
```

## Relationship Handling

### Eager Loading

Always eager load relationships to avoid N+1 queries:

```php
// Good: Eager load relationships
$users = User::with(['posts', 'comments'])->get();
$toon = Toon::fromEloquentCollection($users, ['posts', 'comments']);

// Bad: Will cause N+1 queries
$users = User::all();
$toon = Toon::fromEloquentCollection($users, ['posts', 'comments']);
```

### Nested Relationships

Handle nested relationships:

```php
$users = User::with(['posts.comments', 'profile'])->get();
$toon = Toon::fromEloquentCollection($users, ['posts.comments', 'profile']);
```

### Relationship Constraints

Apply constraints to relationships:

```php
$users = User::with(['posts' => function ($query) {
    $query->where('published', true);
}])->get();

$toon = Toon::fromEloquentCollection($users, ['posts']);
```

## Model Attributes

### Hidden Attributes

Hidden attributes are excluded from TOON output:

```php
class User extends Model
{
    protected $hidden = ['password', 'api_token'];
}
```

### Visible Attributes

Use `$visible` to specify allowed attributes:

```php
class User extends Model
{
    protected $visible = ['id', 'name', 'email'];
}
```

### Appends

Accessors appended to the model are included:

```php
class User extends Model
{
    protected $appends = ['full_name'];
    
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
```

## Caching

Database conversions can be cached for performance:

```php
// Cache with default TTL
$toon = Toon::fromEloquent($user);

// Cache with custom TTL (in seconds)
$toon = Toon::fromEloquent($user, null, 7200); // 2 hours
```

### Cache Configuration

Configure caching in `config/toon.php`:

```php
'cache' => [
    'enabled' => true,
    'operations' => [
        'eloquent' => true,
        'collection' => true,
        'query_builder' => true,
    ],
],
```

## Best Practices

### 1. Eager Load Relationships

Always eager load relationships to avoid N+1 queries:

```php
// Good
$users = User::with('profile')->get();
$toon = Toon::fromEloquentCollection($users, ['profile']);

// Bad - causes N+1 queries
$users = User::all();
$toon = Toon::fromEloquentCollection($users, ['profile']);
```

### 2. Use Chunked Processing for Large Datasets

For large datasets, use chunked processing:

```php
foreach (QueryBuilderToonConverter::toToonChunked(
    User::query(),
    chunkSize: 1000
) as $chunkToon) {
    // Process chunk
}
```

### 3. Select Only Needed Columns

Select only the columns you need:

```php
$toon = Toon::fromQueryBuilder(
    User::query(),
    ['id', 'name', 'email'] // Only these columns
);
```

### 4. Cache Frequently Accessed Data

Cache conversions for frequently accessed data:

```php
// Cache for 1 hour
$toon = Toon::fromEloquent($user, null, 3600);
```

### 5. Handle Empty Results

Always check for empty results:

```php
$users = User::where('active', false)->get();

if ($users->isEmpty()) {
    // Handle empty result
} else {
    $toon = Toon::fromEloquentCollection($users);
}
```

## Examples

### Export Users to TOON

```php
use App\Models\User;
use LaravelPlus\Toon\Facades\Toon;

$users = User::with('profile')->get();
$toon = Toon::fromEloquentCollection($users, ['profile']);

// Save to file
file_put_contents('users.toon', $toon);
```

### API Response with TOON

```php
use App\Models\Product;
use LaravelPlus\Toon\Facades\Toon;

public function index()
{
    $products = Product::with('category')->get();
    $toon = Toon::fromEloquentCollection($products, ['category']);
    
    return response($toon, 200)
        ->header('Content-Type', 'text/plain');
}
```

### Chunked Export

```php
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;

public function exportUsers()
{
    $file = fopen('users_export.toon', 'w');
    
    foreach (QueryBuilderToonConverter::toToonChunked(
        User::query(),
        chunkSize: 1000
    ) as $chunkToon) {
        fwrite($file, $chunkToon);
    }
    
    fclose($file);
}
```

### Filtered Collection

```php
use App\Models\Order;

$orders = Order::where('status', 'completed')
    ->where('created_at', '>=', now()->subMonth())
    ->with('items')
    ->get();
    
$toon = Toon::fromEloquentCollection($orders, ['items']);
```

## Performance Considerations

### Memory Usage

- Use chunked processing for datasets larger than 10,000 records
- Consider disabling caching for one-time exports
- Select only needed columns to reduce memory usage

### Query Optimization

- Use eager loading to avoid N+1 queries
- Apply database indexes for filtered queries
- Use `select()` to limit columns when possible

### Caching Strategy

- Cache frequently accessed conversions
- Use appropriate TTL based on data freshness requirements
- Clear cache when data changes

## Next Steps

- [LLM Support](06-llm-support.md) - Using database data with LLMs
- [Format Converters](07-format-converters.md) - Converting database exports
- [Advanced Usage](08-advanced-usage.md) - Custom database converters
- [API Reference](09-api-reference.md) - Complete API documentation


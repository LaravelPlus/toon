# Format Converters

The Laravel TOON package supports conversion between TOON format and several common data formats: JSON, XML, YAML, CSV, and XLSX.

## JSON Conversion

### TOON to JSON

Convert TOON format to JSON:

```php
use LaravelPlus\Toon\Facades\Toon;

$toon = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$json = Toon::toJson($toon);
```

### JSON Flags

Customize JSON output with flags:

```php
// Pretty print with unescaped slashes and unicode
$json = Toon::toJson($toon, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

// Compact JSON
$json = Toon::toJson($toon, 0);

// Escape slashes
$json = Toon::toJson($toon, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
```

### JSON to TOON

Convert JSON to TOON format:

```php
$json = '{"users":[{"id":1,"name":"Alice"},{"id":2,"name":"Bob"}]}';
$toon = Toon::fromJson($json);
```

### JSON Depth

Control maximum depth for JSON parsing:

```php
// Default depth: 512
$toon = Toon::fromJson($json);

// Custom depth
$toon = Toon::fromJson($json, depth: 1024);
```

### Using Helper Function

```php
// TOON to JSON
$json = toon($toon)->toJson();

// JSON to TOON
$toon = toon($json)->fromJson();
```

### Direct Converter Usage

```php
use LaravelPlus\Toon\Converters\JsonConverter;

// TOON to JSON
$json = JsonConverter::toJson($toon);

// JSON to TOON
$toon = JsonConverter::fromJson($json);
```

## XML Conversion

### TOON to XML

Convert TOON format to XML:

```php
$toon = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$xml = Toon::toXml($toon);
```

### Custom Root Element

Specify a custom root element:

```php
$xml = Toon::toXml($toon, rootElement: 'data');
```

### XML Version and Encoding

Customize XML declaration:

```php
$xml = Toon::toXml(
    $toon,
    rootElement: 'users',
    version: '1.0',
    encoding: 'UTF-8'
);
```

### XML to TOON

Convert XML to TOON format:

```php
$xml = '<?xml version="1.0"?><root><users><id>1</id><name>Alice</name></users></root>';
$toon = Toon::fromXml($xml);
```

### Using Helper Function

```php
// TOON to XML
$xml = toon($toon)->toXml(rootElement: 'data');

// XML to TOON
$toon = toon($xml)->fromXml();
```

### Direct Converter Usage

```php
use LaravelPlus\Toon\Converters\XmlConverter;

// TOON to XML
$xml = XmlConverter::toXml($toon, rootElement: 'data');

// XML to TOON
$toon = XmlConverter::fromXml($xml);
```

## YAML Conversion

### TOON to YAML

Convert TOON format to YAML:

```php
$toon = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$yaml = Toon::toYaml($toon);
```

### YAML Options

Customize YAML output:

```php
// Custom inline level and indent
$yaml = Toon::toYaml($toon, inline: 2, indent: 2);

// Different inline level
$yaml = Toon::toYaml($toon, inline: 4, indent: 4);
```

### YAML Flags

Use YAML flags for special formatting:

```php
use Symfony\Component\Yaml\Yaml;

$yaml = Toon::toYaml($toon, flags: Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK);
```

### YAML to TOON

Convert YAML to TOON format:

```php
$yaml = "users:\n  - id: 1\n    name: Alice\n  - id: 2\n    name: Bob";
$toon = Toon::fromYaml($yaml);
```

### Using Helper Function

```php
// TOON to YAML
$yaml = toon($toon)->toYaml();

// YAML to TOON
$toon = toon($yaml)->fromYaml();
```

### Direct Converter Usage

```php
use LaravelPlus\Toon\Converters\YamlConverter;

// TOON to YAML
$yaml = YamlConverter::toYaml($toon, inline: 2, indent: 2);

// YAML to TOON
$toon = YamlConverter::fromYaml($yaml);
```

## CSV Conversion

### TOON to CSV

Convert TOON format to CSV:

```php
$toon = "users[2]{id,name,role}:\n  1,Alice,admin\n  2,Bob,user";
$csv = Toon::toCsv($toon);
```

### CSV Options

Customize CSV output:

```php
// With headers
$csv = Toon::toCsv($toon, includeHeaders: true);

// Without headers
$csv = Toon::toCsv($toon, includeHeaders: false);

// Custom delimiter
$csv = Toon::toCsv($toon, delimiter: ';');

// Custom enclosure and escape
$csv = Toon::toCsv($toon, enclosure: "'", escape: '\\');
```

### CSV to TOON

Convert CSV to TOON format:

```php
$csv = "id,name,role\n1,Alice,admin\n2,Bob,user";
$toon = Toon::fromCsv($csv);
```

### Custom CSV Parsing

Handle different CSV formats:

```php
// Semicolon delimiter
$csv = "id;name;role\n1;Alice;admin";
$toon = Toon::fromCsv($csv, delimiter: ';');

// Custom enclosure
$toon = Toon::fromCsv($csv, enclosure: "'", escape: '\\');
```

### Using Helper Function

```php
// TOON to CSV
$csv = toon($toon)->toCsv();

// CSV to TOON
$toon = toon($csv)->fromCsv();
```

### Direct Converter Usage

```php
use LaravelPlus\Toon\Converters\CsvConverter;

// TOON to CSV
$csv = CsvConverter::toCsv($toon, includeHeaders: true);

// CSV to TOON
$toon = CsvConverter::fromCsv($csv);
```

## XLSX Conversion

### TOON to XLSX

Convert TOON format to XLSX (Excel format):

```php
$toon = "users[2]{id,name,role}:\n  1,Alice,admin\n  2,Bob,user";
$xlsxBase64 = Toon::toXlsx($toon);
```

The method returns base64-encoded XLSX content.

### Save to File

Save XLSX to a file:

```php
$xlsxBase64 = Toon::toXlsx($toon);
file_put_contents('users.xlsx', base64_decode($xlsxBase64));
```

### XLSX Options

Customize XLSX output:

```php
// With headers
$xlsx = Toon::toXlsx($toon, includeHeaders: true);

// Without headers
$xlsx = Toon::toXlsx($toon, includeHeaders: false);

// Custom sheet name
$xlsx = Toon::toXlsx($toon, sheetName: 'Users');
```

### XLSX to TOON

Convert XLSX file to TOON format:

```php
// From file path
$toon = Toon::fromXlsx('users.xlsx');

// From base64 encoded content
$toon = Toon::fromXlsx($xlsxBase64);

// Specific sheet
$toon = Toon::fromXlsx('users.xlsx', sheetName: 'Sheet1');
```

### Using Helper Function

```php
// TOON to XLSX
$xlsx = toon($toon)->toXlsx(sheetName: 'Data');

// XLSX to TOON
$toon = toon('file.xlsx')->fromXlsx();
```

### Direct Converter Usage

```php
use LaravelPlus\Toon\Converters\XlsxConverter;

// TOON to XLSX (returns base64)
$xlsxBase64 = XlsxConverter::toXlsx($toon, includeHeaders: true, sheetName: 'Data');

// XLSX to TOON
$toon = XlsxConverter::fromXlsx('data.xlsx', sheetName: 'Sheet1');
```

## Round-Trip Conversion

Verify data integrity with round-trip conversion:

```php
// TOON -> JSON -> TOON
$original = "users[2]{id,name}:\n  1,Alice\n  2,Bob";
$json = Toon::toJson($original);
$back = Toon::fromJson($json);
// $back should match $original (after decoding and re-encoding)

// TOON -> XML -> TOON
$xml = Toon::toXml($original);
$back = Toon::fromXml($xml);
```

## Format-Specific Considerations

### JSON

- Preserves all data types
- Supports nested structures
- Can be pretty-printed or compact
- Unicode handling options

### XML

- Requires root element
- Supports attributes (limited)
- Namespace support (limited)
- Encoding declaration

### YAML

- Human-readable format
- Supports comments (not preserved)
- Inline vs block style options
- Indentation-sensitive

### CSV

- Best for tabular data
- Requires consistent structure
- Delimiter and enclosure options
- Header row support

### XLSX

- Excel-compatible format
- Supports multiple sheets
- Preserves data types
- Large file support

## Best Practices

### 1. Choose the Right Format

Select the format based on your use case:

- **JSON**: APIs, web applications
- **XML**: Legacy systems, document formats
- **YAML**: Configuration files, documentation
- **CSV**: Spreadsheet applications, data import/export
- **XLSX**: Excel compatibility, complex spreadsheets

### 2. Handle Encoding

Always specify encoding for XML:

```php
$xml = Toon::toXml($toon, encoding: 'UTF-8');
```

### 3. Validate After Conversion

Validate converted data:

```php
$json = Toon::toJson($toon);
$data = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    // Handle error
}
```

### 4. Use Appropriate Options

Use format-specific options for better results:

```php
// JSON: Pretty print for readability
$json = Toon::toJson($toon, JSON_PRETTY_PRINT);

// CSV: Include headers for clarity
$csv = Toon::toCsv($toon, includeHeaders: true);

// XLSX: Custom sheet name
$xlsx = Toon::toXlsx($toon, sheetName: 'Data');
```

### 5. Handle Large Files

For large files, consider streaming or chunking:

```php
// For CSV, write incrementally
$file = fopen('large.csv', 'w');
// Process in chunks and write
fclose($file);
```

## Examples

### Export to Multiple Formats

```php
$data = ['users' => User::all()->toArray()];
$toon = Toon::encode($data);

// Export to all formats
file_put_contents('users.json', Toon::toJson($toon));
file_put_contents('users.xml', Toon::toXml($toon, rootElement: 'users'));
file_put_contents('users.yaml', Toon::toYaml($toon));
file_put_contents('users.csv', Toon::toCsv($toon));
file_put_contents('users.xlsx', base64_decode(Toon::toXlsx($toon)));
```

### API Response with JSON

```php
public function index()
{
    $users = User::all();
    $toon = Toon::fromEloquentCollection($users);
    $json = Toon::toJson($toon);
    
    return response()->json(json_decode($json, true));
}
```

### Import from CSV

```php
$csv = file_get_contents('users.csv');
$toon = Toon::fromCsv($csv);
$data = Toon::decode($toon);

foreach ($data['users'] as $userData) {
    User::create($userData);
}
```

## Next Steps

- [Database Integration](05-database-integration.md) - Converting database results
- [Advanced Usage](08-advanced-usage.md) - Custom converters
- [API Reference](09-api-reference.md) - Complete API documentation


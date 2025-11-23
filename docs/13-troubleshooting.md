# Troubleshooting

This document covers common issues, error messages, and solutions when using the Laravel TOON package.

## Common Issues

### Service Provider Not Found

**Problem:** Package methods are not available or facade doesn't work.

**Solutions:**

1. Clear configuration cache:
   ```bash
   php artisan config:clear
   ```

2. Clear application cache:
   ```bash
   php artisan cache:clear
   ```

3. Run composer dump-autoload:
   ```bash
   composer dump-autoload
   ```

4. Verify package is installed:
   ```bash
   composer show laravelplus/toon
   ```

### Encoding Fails with Maximum Depth Error

**Problem:** "Maximum depth exceeded" error when encoding deeply nested data.

**Solutions:**

1. Increase maximum depth:
   ```php
   $toon = Toon::encode($data, maxDepth: 200);
   ```

2. Flatten nested structure if possible

3. Check for circular references (not supported)

### Decoding Fails with Syntax Error

**Problem:** "Invalid syntax" or "Decoding failed" errors.

**Solutions:**

1. Validate the TOON string first:
   ```php
   $validation = Toon::validate($toon);
   if (!$validation['valid']) {
       foreach ($validation['errors'] as $error) {
           echo $error;
       }
   }
   ```

2. Check for common issues:
   - Missing colons after keys
   - Incorrect indentation
   - Malformed array declarations
   - Invalid characters

3. Use the fix method for LLM responses:
   ```php
   $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
   $fixed = $decoder->fix($toon);
   ```

### Array Length Mismatch

**Problem:** "Array length mismatch" validation error.

**Solutions:**

1. Check that `[N]` declaration matches actual count:
   ```toon
   users[2]{id,name}:  // Declares 2 items
     1,Alice           // Item 1
     2,Bob             // Item 2
   ```

2. Count rows manually and update declaration

3. Ensure no extra or missing rows

### Field Count Mismatch

**Problem:** "Field count mismatch" validation error.

**Solutions:**

1. Check that all rows have the same number of fields:
   ```toon
   users[2]{id,name,role}:  // Declares 3 fields
     1,Alice,admin          // 3 fields - correct
     2,Bob                   // 2 fields - error!
   ```

2. Ensure all rows match the declared field count

3. Check for missing commas or extra commas

### Cache Not Working

**Problem:** Caching doesn't seem to be working.

**Solutions:**

1. Verify caching is enabled:
   ```php
   // In config/toon.php
   'cache' => [
       'enabled' => true,
   ],
   ```

2. Check cache store configuration:
   ```php
   'cache' => [
       'store' => 'redis', // or 'file', 'database', etc.
   ],
   ```

3. Verify cache store is configured in `config/cache.php`

4. Clear cache and try again:
   ```php
   Toon::clearCache();
   ```

### Memory Issues with Large Datasets

**Problem:** Out of memory errors when processing large datasets.

**Solutions:**

1. Use chunked processing:
   ```php
   foreach (QueryBuilderToonConverter::toToonChunked(
       User::query(),
       chunkSize: 1000
   ) as $chunkToon) {
       // Process chunk
   }
   ```

2. Increase PHP memory limit:
   ```php
   ini_set('memory_limit', '512M');
   ```

3. Disable caching for one-time operations:
   ```php
   // In config/toon.php
   'cache' => [
       'operations' => [
           'encode' => false,
       ],
   ],
   ```

### Eloquent Relationships Not Included

**Problem:** Relationships are not included in TOON output.

**Solutions:**

1. Eager load relationships:
   ```php
   $users = User::with('profile')->get();
   $toon = Toon::fromEloquentCollection($users, ['profile']);
   ```

2. Specify relationships explicitly:
   ```php
   $toon = Toon::fromEloquent($user, ['posts', 'comments']);
   ```

3. Check that relationships are properly defined in models

### Format Conversion Fails

**Problem:** Converting between formats fails.

**Solutions:**

1. Validate TOON string first:
   ```php
   $validation = Toon::validate($toon);
   if (!$validation['valid']) {
       // Fix TOON string first
   }
   ```

2. Check format-specific requirements:
   - JSON: Valid JSON structure
   - XML: Valid XML structure
   - CSV: Tabular data structure
   - YAML: Valid YAML syntax

3. Handle format-specific errors:
   ```php
   try {
       $json = Toon::toJson($toon);
   } catch (\Exception $e) {
       \Log::error('JSON conversion failed', ['error' => $e->getMessage()]);
   }
   ```

## Error Messages Explained

### "Maximum depth exceeded"

**Cause:** Data structure exceeds maximum nesting depth (default: 100).

**Solution:** Increase max depth or flatten structure.

### "Decoding failed: ..."

**Cause:** TOON string cannot be parsed.

**Solution:** Validate and fix TOON string, check syntax.

### "Array length mismatch for table: declared N, found M"

**Cause:** Array length declaration doesn't match actual row count.

**Solution:** Update declaration or fix row count.

### "Field count mismatch in row N: expected X, found Y"

**Cause:** Tabular array row has wrong number of fields.

**Solution:** Ensure all rows have correct field count.

### "Invalid syntax: missing colon after key"

**Cause:** Malformed TOON syntax.

**Solution:** Check TOON syntax rules and fix format.

### "Invalid nesting: unexpected indentation level"

**Cause:** Incorrect indentation in nested structures.

**Solution:** Ensure consistent indentation (typically 2 spaces per level).

## Performance Issues

### Slow Encoding

**Solutions:**

1. Enable caching:
   ```php
   'cache' => [
       'operations' => [
           'encode' => true,
       ],
   ],
   ```

2. Structure data for tabular format when possible

3. Limit nesting depth

### Slow Decoding

**Solutions:**

1. Disable validation for trusted sources:
   ```php
   $data = Toon::decode($toon); // No validation
   ```

2. Cache decoded results if used multiple times

3. Use chunked processing for large datasets

### High Memory Usage

**Solutions:**

1. Use chunked processing:
   ```php
   foreach (QueryBuilderToonConverter::toToonChunked($query) as $chunk) {
       // Process chunk
   }
   ```

2. Disable caching for one-time operations

3. Select only needed columns from database

## Configuration Issues

### Configuration Not Applied

**Solutions:**

1. Clear configuration cache:
   ```bash
   php artisan config:clear
   ```

2. Verify configuration file exists:
   ```bash
   php artisan vendor:publish --tag=toon-config
   ```

3. Check environment variables are set correctly

### Cache Store Not Found

**Solutions:**

1. Verify cache store is configured in `config/cache.php`

2. Check store name matches exactly (case-sensitive)

3. Ensure cache driver is installed and configured

## LLM Integration Issues

### LLM Response Validation Fails

**Solutions:**

1. Always validate LLM responses:
   ```php
   $result = Toon::fromLlmWithValidation($llmResponse);
   ```

2. Use fix method for common issues:
   ```php
   $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
   $fixed = $decoder->fix($llmResponse);
   ```

3. Include TOON format instructions in prompt:
   ```php
   $prompt = Toon::prompt()
       ->withInstructions(true)
       ->withData($data)
       ->build();
   ```

### LLM Doesn't Return TOON Format

**Solutions:**

1. Include format instructions:
   ```php
   $prompt = Toon::prompt()
       ->withInstructions(true)
       ->build();
   ```

2. Be explicit in system prompt:
   ```php
   $prompt = Toon::prompt()
       ->system('You must respond in TOON format')
       ->build();
   ```

3. Validate and fix response:
   ```php
   $result = Toon::fromLlmWithValidation($llmResponse);
   if (!$result['valid']) {
       $decoder = new \LaravelPlus\Toon\Llm\ToonDecoder();
       $fixed = $decoder->fix($llmResponse);
   }
   ```

## Database Issues

### Query Builder Conversion Fails

**Solutions:**

1. Verify query is valid:
   ```php
   $query = User::query()->where('active', true);
   $toon = Toon::fromQueryBuilder($query);
   ```

2. Check for unsupported query types

3. Use chunked processing for large results

### Eloquent Model Conversion Fails

**Solutions:**

1. Check model is properly loaded:
   ```php
   $user = User::find(1);
   if ($user) {
       $toon = Toon::fromEloquent($user);
   }
   ```

2. Verify relationships are properly defined

3. Check for hidden attributes that might affect output

## FAQ

### Q: Can I use TOON with circular references?

**A:** No, TOON format does not support circular references. Flatten your data structure or use references/IDs instead.

### Q: What's the maximum array size?

**A:** There's no hard limit, but very large arrays may cause memory issues. Use chunked processing for large datasets.

### Q: Can I customize the indentation?

**A:** Currently, indentation is fixed at 2 spaces per level. This is part of the TOON specification.

### Q: Does TOON preserve data types?

**A:** Yes, TOON preserves PHP data types (string, integer, float, boolean, null, array).

### Q: Can I use TOON with non-Laravel applications?

**A:** The package is Laravel-specific, but the TOON format itself can be used in any language. Check the TOON specification for other implementations.

### Q: How do I handle special characters in strings?

**A:** Special characters are handled automatically. Commas, colons, and newlines in string values are preserved correctly.

### Q: Can I disable validation?

**A:** Yes, use `Toon::decode()` instead of `Toon::fromLlmWithValidation()` for trusted sources. You can also disable specific validators in configuration.

### Q: Is TOON format case-sensitive?

**A:** Yes, keys are case-sensitive. 'User' and 'user' are different keys.

## Getting Help

If you encounter issues not covered here:

1. Check the [API Reference](09-api-reference.md) for method signatures
2. Review [Examples](12-examples.md) for usage patterns
3. Check the [Validation](11-validation.md) documentation for validation issues
4. Review error messages carefully - they often indicate the specific problem

## Next Steps

- [Examples](12-examples.md) - See working examples
- [API Reference](09-api-reference.md) - Complete API documentation
- [Validation](11-validation.md) - Validation system details


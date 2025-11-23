# Introduction

## What is TOON?

TOON (Token-Oriented Object Notation) is a compact, human-readable encoding format designed specifically for efficient data representation in LLM (Large Language Model) contexts. It combines the best aspects of YAML's indentation-based structure for nested objects with CSV-style tabular layouts for uniform arrays.

TOON format is optimized to minimize token count while maintaining explicit structure that helps language models parse and validate data reliably. This makes it an ideal format for:

- Sending data to LLM APIs where token count directly impacts cost
- Structuring data in prompts for better model comprehension
- Storing structured data in a compact, readable format
- Converting between various data formats efficiently

## Package Overview

The Laravel TOON package provides a comprehensive implementation of the TOON format specification for Laravel applications. It offers:

- Full encoding and decoding of PHP arrays to/from TOON format
- Seamless integration with Laravel's Eloquent ORM
- Support for Query Builder and Collections
- LLM-specific encoding and decoding with validation
- Format converters for JSON, XML, YAML, CSV, and XLSX
- Caching support for improved performance
- Extensible architecture following SOLID principles

## Key Features

### Token Efficiency

TOON format significantly reduces token count compared to JSON, especially for uniform arrays. By declaring structure once and streaming data compactly, TOON can reduce token usage by 50-70% for tabular data.

### Explicit Structure

Unlike CSV, TOON explicitly declares:
- Array lengths using `[N]` notation
- Field names for tabular arrays using `{field1,field2}` notation
- Nested object hierarchies through indentation

This explicit structure helps LLMs parse data more reliably and enables built-in validation.

### Database Integration

The package provides seamless integration with Laravel's database layer:

- Convert Eloquent models directly to TOON format
- Support for eager loading relationships
- Query Builder integration for complex queries
- Collection support for in-memory data structures
- Chunked processing for large datasets

### LLM Support

Specialized features for working with Large Language Models:

- LLM-optimized encoding with validation metadata
- Response decoding with validation
- Prompt builder for constructing LLM prompts
- Pre-built prompt templates for common use cases

### Format Conversion

Convert TOON format to and from:

- JSON (with customizable flags)
- XML (with configurable root elements and encoding)
- YAML (with inline and indent options)
- CSV (with customizable delimiters and enclosures)
- XLSX (Excel spreadsheet format)

### Caching

Built-in caching support to improve performance:

- Configurable cache stores
- Operation-specific cache control
- Custom TTL per operation
- Cache key management

## Use Cases

### LLM Integration

When building applications that interact with LLM APIs, TOON format helps:

- Reduce API costs by minimizing token usage
- Improve model comprehension with explicit structure
- Validate LLM responses automatically
- Build structured prompts efficiently

### Data Export

TOON format is useful for:

- Exporting database records in a compact format
- Creating data dumps for analysis
- Generating reports with minimal file size
- Sharing structured data between systems

### API Responses

For APIs that need to send structured data:

- Reduce response payload size
- Maintain human readability
- Support easy conversion to other formats
- Enable efficient data streaming

### Data Processing

When processing large datasets:

- Efficient serialization format
- Easy parsing and validation
- Support for chunked processing
- Memory-efficient operations

## TOON Format Specification

TOON supports three main data structures:

### Tabular Arrays

For uniform arrays of objects, TOON uses a tabular format that declares structure once:

```toon
users[2]{id,name,role}:
  1,Alice,admin
  2,Bob,user
```

The `[2]` declares the array length, `{id,name,role}` declares the field names, and each row contains comma-separated values in the declared order.

### Inline Arrays

For arrays of primitive values, TOON uses inline format:

```toon
tags[3]: php,laravel,toon
```

The `[3]` declares the array length, followed by comma-separated values.

### Objects

For nested object structures, TOON uses indentation (similar to YAML):

```toon
user:
  name: Alice
  profile:
    bio: Developer
    age: 30
```

Indentation indicates nesting level, with each level typically using two spaces.

### Mixed Structures

TOON supports complex nested structures combining all three formats:

```toon
context:
  task: Our favorite hikes together
  location: Boulder
  season: spring_2025
friends[3]: ana,luis,sam
hikes[2]{companion,distanceKm,elevationGain,id,name,wasSunny}:
  1,Blue Lake Trail,7.5,320,ana,true
  2,Ridge Overlook,9.2,540,luis,false
```

## Benefits Over Other Formats

### Compared to JSON

- **Token Efficiency**: 50-70% reduction in tokens for tabular data
- **Explicit Structure**: Array lengths and field declarations aid parsing
- **Human Readable**: Easier to read and edit than minified JSON
- **Validation**: Built-in structure validation capabilities

### Compared to CSV

- **Structure Declaration**: Field names and types are explicit
- **Nested Data**: Supports objects and nested arrays
- **Type Safety**: Better handling of complex data types
- **Validation**: Array length and field count validation

### Compared to YAML

- **Compactness**: More compact for uniform arrays
- **Explicit Counts**: Array lengths are declared, not inferred
- **LLM Optimized**: Designed specifically for token efficiency
- **Tabular Data**: Specialized format for tabular data

## Package Philosophy

The Laravel TOON package follows these principles:

- **Lossless Conversion**: All conversions maintain data integrity
- **Performance First**: Optimized for speed and memory efficiency
- **Extensibility**: Easy to extend with custom strategies and converters
- **Laravel Integration**: Seamless integration with Laravel's ecosystem
- **Type Safety**: Strong typing throughout the codebase
- **SOLID Principles**: Clean architecture with interfaces and abstractions

## Next Steps

- [Installation Guide](02-installation.md) - Learn how to install and configure the package
- [Getting Started](03-getting-started.md) - Quick start with basic examples
- [Encoding and Decoding](04-encoding-decoding.md) - Deep dive into core functionality
- [API Reference](09-api-reference.md) - Complete API documentation


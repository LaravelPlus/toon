<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use LaravelPlus\Toon\Llm\PromptBuilder;

/**
 * Interface for TOON manager operations.
 */
interface ToonManagerInterface
{
    /**
     * Encode data to TOON format.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    public function encode(array $data): string;

    /**
     * Decode TOON format to array.
     *
     * @return array<mixed>
     */
    public function decode(string $toon): array;

    /**
     * Convert Eloquent model to TOON.
     */
    public function fromEloquent(Model $model, ?array $relations = null): string;

    /**
     * Convert Eloquent collection to TOON.
     */
    public function fromEloquentCollection(EloquentCollection $collection, ?array $relations = null): string;

    /**
     * Convert Query Builder to TOON.
     *
     * @param  Builder|QueryBuilder  $query
     * @param  array<string>|null  $columns
     */
    public function fromQueryBuilder(Builder|QueryBuilder $query, ?array $columns = null): string;

    /**
     * Convert Collection to TOON.
     */
    public function fromCollection(Collection $collection): string;

    /**
     * Encode for LLM prompts.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    public function forLlm(array $data): string;

    /**
     * Decode LLM response.
     *
     * @return array<mixed>
     */
    public function fromLlm(string $toon): array;

    /**
     * Decode LLM response with validation.
     *
     * @return array{data: array<mixed>, valid: bool, errors: array<string>}
     */
    public function fromLlmWithValidation(string $toon): array;

    /**
     * Create a prompt builder.
     */
    public function prompt(): PromptBuilder;

    /**
     * Validate TOON string.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    public function validate(string $toon): array;

    /**
     * Convert TOON to JSON.
     *
     * @param  int  $flags
     * @return string
     */
    public function toJson(string $toon, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE): string;

    /**
     * Convert JSON to TOON.
     *
     * @param  int  $depth
     * @return string
     */
    public function fromJson(string $json, int $depth = 512): string;

    /**
     * Convert TOON to XML.
     *
     * @param  string  $rootElement
     * @param  string  $version
     * @param  string  $encoding
     * @return string
     */
    public function toXml(
        string $toon,
        string $rootElement = 'root',
        string $version = '1.0',
        string $encoding = 'UTF-8'
    ): string;

    /**
     * Convert XML to TOON.
     *
     * @return string
     */
    public function fromXml(string $xml): string;

    /**
     * Convert TOON to YAML.
     *
     * @param  int  $inline
     * @param  int  $indent
     * @param  int  $flags
     * @return string
     */
    public function toYaml(
        string $toon,
        int $inline = 2,
        int $indent = 2,
        int $flags = 0
    ): string;

    /**
     * Convert YAML to TOON.
     *
     * @param  int  $flags
     * @return string
     */
    public function fromYaml(string $yaml, int $flags = 0): string;

    /**
     * Convert TOON to CSV.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @param  bool  $includeHeaders
     * @return string
     */
    public function toCsv(
        string $toon,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\',
        bool $includeHeaders = true
    ): string;

    /**
     * Convert CSV to TOON.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @return string
     */
    public function fromCsv(
        string $csv,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\'
    ): string;

    /**
     * Convert TOON to XLSX.
     *
     * @param  bool  $includeHeaders
     * @param  string  $sheetName
     * @return string Base64 encoded XLSX content
     */
    public function toXlsx(
        string $toon,
        bool $includeHeaders = true,
        string $sheetName = 'Sheet1'
    ): string;

    /**
     * Convert XLSX to TOON.
     *
     * @param  string  $xlsxPath Path to XLSX file or base64 encoded content
     * @param  string|null  $sheetName Optional sheet name to read
     * @return string
     */
    public function fromXlsx(
        string $xlsxPath,
        ?string $sheetName = null
    ): string;
}


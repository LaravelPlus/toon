<?php

declare(strict_types=1);

namespace LaravelPlus\Toon;

use LaravelPlus\Toon\Contracts\ToonManagerInterface;

/**
 * Helper class for fluent TOON operations.
 */
final class ToonHelper
{
    /**
     * Create a new TOON helper instance.
     *
     * @param  array<mixed>|string|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|null  $data
     */
    public function __construct(
        private readonly ToonManagerInterface $manager,
        private readonly array|string|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|null $data = null
    ) {
    }

    /**
     * Encode data to TOON format.
     *
     * @param  array<mixed>|null  $data
     * @return string
     */
    public function encode(?array $data = null): string
    {
        $dataToEncode = $data ?? $this->data;

        if (! is_array($dataToEncode)) {
            throw new \InvalidArgumentException('Data must be an array to encode');
        }

        return $this->manager->encode($dataToEncode);
    }

    /**
     * Decode TOON format to array.
     *
     * @param  string|null  $toon
     * @return array<mixed>
     */
    public function decode(?string $toon = null): array
    {
        $toonToDecode = $toon ?? $this->data;

        if (! is_string($toonToDecode)) {
            throw new \InvalidArgumentException('TOON must be a string to decode');
        }

        return $this->manager->decode($toonToDecode);
    }

    /**
     * Convert Eloquent model to TOON.
     *
     * @param  \Illuminate\Database\Eloquent\Model|null  $model
     * @param  array<string>|null  $relations
     * @return string
     */
    public function fromEloquent(?\Illuminate\Database\Eloquent\Model $model = null, ?array $relations = null): string
    {
        if ($model === null && $this->data instanceof \Illuminate\Database\Eloquent\Model) {
            $model = $this->data;
        }

        if (! $model instanceof \Illuminate\Database\Eloquent\Model) {
            throw new \InvalidArgumentException('Model must be an Eloquent model instance');
        }

        return $this->manager->fromEloquent($model, $relations);
    }

    /**
     * Convert Eloquent collection to TOON.
     *
     * @param  \Illuminate\Database\Eloquent\Collection|null  $collection
     * @param  array<string>|null  $relations
     * @return string
     */
    public function fromEloquentCollection(?\Illuminate\Database\Eloquent\Collection $collection = null, ?array $relations = null): string
    {
        if ($collection === null && $this->data instanceof \Illuminate\Database\Eloquent\Collection) {
            $collection = $this->data;
        }

        if (! $collection instanceof \Illuminate\Database\Eloquent\Collection) {
            throw new \InvalidArgumentException('Collection must be an Eloquent collection instance');
        }

        return $this->manager->fromEloquentCollection($collection, $relations);
    }

    /**
     * Convert Query Builder to TOON.
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|null  $query
     * @param  array<string>|null  $columns
     * @return string
     */
    public function fromQueryBuilder(\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|null $query = null, ?array $columns = null): string
    {
        if ($query === null && ($this->data instanceof \Illuminate\Database\Eloquent\Builder || $this->data instanceof \Illuminate\Database\Query\Builder)) {
            $query = $this->data;
        }

        if (! $query instanceof \Illuminate\Database\Eloquent\Builder && ! $query instanceof \Illuminate\Database\Query\Builder) {
            throw new \InvalidArgumentException('Query must be a Builder instance');
        }

        return $this->manager->fromQueryBuilder($query, $columns);
    }

    /**
     * Convert Collection to TOON.
     *
     * @param  \Illuminate\Support\Collection|null  $collection
     * @return string
     */
    public function fromCollection(?\Illuminate\Support\Collection $collection = null): string
    {
        if ($collection === null && $this->data instanceof \Illuminate\Support\Collection) {
            $collection = $this->data;
        }

        if (! $collection instanceof \Illuminate\Support\Collection) {
            throw new \InvalidArgumentException('Collection must be a Laravel Collection instance');
        }

        return $this->manager->fromCollection($collection);
    }

    /**
     * Encode for LLM prompts.
     *
     * @param  array<mixed>|null  $data
     * @return string
     */
    public function forLlm(?array $data = null): string
    {
        $dataToEncode = $data ?? $this->data;

        if (! is_array($dataToEncode)) {
            throw new \InvalidArgumentException('Data must be an array to encode for LLM');
        }

        return $this->manager->forLlm($dataToEncode);
    }

    /**
     * Decode LLM response.
     *
     * @param  string|null  $toon
     * @return array<mixed>
     */
    public function fromLlm(?string $toon = null): array
    {
        $toonToDecode = $toon ?? $this->data;

        if (! is_string($toonToDecode)) {
            throw new \InvalidArgumentException('TOON must be a string to decode from LLM');
        }

        return $this->manager->fromLlm($toonToDecode);
    }

    /**
     * Decode LLM response with validation.
     *
     * @param  string|null  $toon
     * @return array{data: array<mixed>, valid: bool, errors: array<string>}
     */
    public function fromLlmWithValidation(?string $toon = null): array
    {
        $toonToDecode = $toon ?? $this->data;

        if (! is_string($toonToDecode)) {
            throw new \InvalidArgumentException('TOON must be a string to decode from LLM');
        }

        return $this->manager->fromLlmWithValidation($toonToDecode);
    }

    /**
     * Create a prompt builder.
     */
    public function prompt(): \LaravelPlus\Toon\Llm\PromptBuilder
    {
        return $this->manager->prompt();
    }

    /**
     * Validate TOON string.
     *
     * @param  string|null  $toon
     * @return array{valid: bool, errors: array<string>}
     */
    public function validate(?string $toon = null): array
    {
        $toonToValidate = $toon ?? $this->data;

        if (! is_string($toonToValidate)) {
            throw new \InvalidArgumentException('TOON must be a string to validate');
        }

        return $this->manager->validate($toonToValidate);
    }

    /**
     * Convert TOON to JSON.
     *
     * @param  string|null  $toon
     * @param  int  $flags
     * @return string
     */
    public function toJson(?string $toon = null, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE): string
    {
        $toonToConvert = $toon ?? $this->data;

        if (! is_string($toonToConvert)) {
            throw new \InvalidArgumentException('TOON must be a string to convert to JSON');
        }

        return $this->manager->toJson($toonToConvert, $flags);
    }

    /**
     * Convert JSON to TOON.
     *
     * @param  string|null  $json
     * @param  int  $depth
     * @return string
     */
    public function fromJson(?string $json = null, int $depth = 512): string
    {
        $jsonToConvert = $json ?? $this->data;

        if (! is_string($jsonToConvert)) {
            throw new \InvalidArgumentException('JSON must be a string to convert to TOON');
        }

        return $this->manager->fromJson($jsonToConvert, $depth);
    }

    /**
     * Convert TOON to XML.
     *
     * @param  string|null  $toon
     * @param  string  $rootElement
     * @param  string  $version
     * @param  string  $encoding
     * @return string
     */
    public function toXml(
        ?string $toon = null,
        string $rootElement = 'root',
        string $version = '1.0',
        string $encoding = 'UTF-8'
    ): string {
        $toonToConvert = $toon ?? $this->data;

        if (! is_string($toonToConvert)) {
            throw new \InvalidArgumentException('TOON must be a string to convert to XML');
        }

        return $this->manager->toXml($toonToConvert, $rootElement, $version, $encoding);
    }

    /**
     * Convert XML to TOON.
     *
     * @param  string|null  $xml
     * @return string
     */
    public function fromXml(?string $xml = null): string
    {
        $xmlToConvert = $xml ?? $this->data;

        if (! is_string($xmlToConvert)) {
            throw new \InvalidArgumentException('XML must be a string to convert to TOON');
        }

        return $this->manager->fromXml($xmlToConvert);
    }

    /**
     * Convert TOON to YAML.
     *
     * @param  string|null  $toon
     * @param  int  $inline
     * @param  int  $indent
     * @param  int  $flags
     * @return string
     */
    public function toYaml(
        ?string $toon = null,
        int $inline = 2,
        int $indent = 2,
        int $flags = 0
    ): string {
        $toonToConvert = $toon ?? $this->data;

        if (! is_string($toonToConvert)) {
            throw new \InvalidArgumentException('TOON must be a string to convert to YAML');
        }

        return $this->manager->toYaml($toonToConvert, $inline, $indent, $flags);
    }

    /**
     * Convert YAML to TOON.
     *
     * @param  string|null  $yaml
     * @param  int  $flags
     * @return string
     */
    public function fromYaml(?string $yaml = null, int $flags = 0): string
    {
        $yamlToConvert = $yaml ?? $this->data;

        if (! is_string($yamlToConvert)) {
            throw new \InvalidArgumentException('YAML must be a string to convert to TOON');
        }

        return $this->manager->fromYaml($yamlToConvert, $flags);
    }

    /**
     * Convert TOON to CSV.
     *
     * @param  string|null  $toon
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @param  bool  $includeHeaders
     * @return string
     */
    public function toCsv(
        ?string $toon = null,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\',
        bool $includeHeaders = true
    ): string {
        $toonToConvert = $toon ?? $this->data;

        if (! is_string($toonToConvert)) {
            throw new \InvalidArgumentException('TOON must be a string to convert to CSV');
        }

        return $this->manager->toCsv($toonToConvert, $delimiter, $enclosure, $escape, $includeHeaders);
    }

    /**
     * Convert CSV to TOON.
     *
     * @param  string|null  $csv
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @return string
     */
    public function fromCsv(
        ?string $csv = null,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\'
    ): string {
        $csvToConvert = $csv ?? $this->data;

        if (! is_string($csvToConvert)) {
            throw new \InvalidArgumentException('CSV must be a string to convert to TOON');
        }

        return $this->manager->fromCsv($csvToConvert, $delimiter, $enclosure, $escape);
    }

    /**
     * Convert TOON to XLSX.
     *
     * @param  string|null  $toon
     * @param  bool  $includeHeaders
     * @param  string  $sheetName
     * @return string Base64 encoded XLSX content
     */
    public function toXlsx(
        ?string $toon = null,
        bool $includeHeaders = true,
        string $sheetName = 'Sheet1'
    ): string {
        $toonToConvert = $toon ?? $this->data;

        if (! is_string($toonToConvert)) {
            throw new \InvalidArgumentException('TOON must be a string to convert to XLSX');
        }

        return $this->manager->toXlsx($toonToConvert, $includeHeaders, $sheetName);
    }

    /**
     * Convert XLSX to TOON.
     *
     * @param  string|null  $xlsxPath Path to XLSX file or base64 encoded content
     * @param  string|null  $sheetName Optional sheet name to read
     * @return string
     */
    public function fromXlsx(
        ?string $xlsxPath = null,
        ?string $sheetName = null
    ): string {
        $xlsxToConvert = $xlsxPath ?? $this->data;

        if (! is_string($xlsxToConvert)) {
            throw new \InvalidArgumentException('XLSX path must be a string to convert to TOON');
        }

        return $this->manager->fromXlsx($xlsxToConvert, $sheetName);
    }
}


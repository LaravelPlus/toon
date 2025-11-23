<?php

declare(strict_types=1);

namespace LaravelPlus\Toon;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\Cache;
use LaravelPlus\Toon\Cache\ToonCacheManager;
use LaravelPlus\Toon\Contracts\ToonManagerInterface;
use LaravelPlus\Toon\Converters\CsvConverter;
use LaravelPlus\Toon\Converters\JsonConverter;
use LaravelPlus\Toon\Converters\XlsxConverter;
use LaravelPlus\Toon\Converters\XmlConverter;
use LaravelPlus\Toon\Converters\YamlConverter;
use LaravelPlus\Toon\Factories\ConverterFactory;
use LaravelPlus\Toon\Llm\PromptBuilder;
use LaravelPlus\Toon\Llm\ToonDecoder;
use LaravelPlus\Toon\Llm\ToonEncoder;
use LaravelPlus\Toon\Validation\ValidationChain;

/**
 * Main manager class for TOON operations.
 */
final class ToonManager implements ToonManagerInterface
{
    private ?ToonCacheManager $cacheManager = null;

    public function __construct(
        private ConverterFactory $converterFactory = new ConverterFactory(),
        private ValidationChain $validationChain = new ValidationChain()
    ) {
        $this->initializeCache();
    }

    /**
     * Initialize cache manager if caching is enabled.
     */
    private function initializeCache(): void
    {
        if (! $this->isCacheEnabled()) {
            return;
        }

        $config = config('toon.cache', []);
        $store = $config['store'] ?? null;
        $prefix = $config['prefix'] ?? 'toon:';
        $ttl = $config['ttl'] ?? 3600;

        $cache = $store !== null ? Cache::store($store) : Cache::store();
        $this->cacheManager = new ToonCacheManager($cache, $prefix, $ttl);
    }

    /**
     * Check if caching is enabled.
     */
    private function isCacheEnabled(): bool
    {
        return config('toon.cache.enabled', true);
    }

    /**
     * Check if specific operation caching is enabled.
     */
    private function isOperationCached(string $operation): bool
    {
        if (! $this->isCacheEnabled()) {
            return false;
        }

        return config("toon.cache.operations.{$operation}", true);
    }

    /**
     * Get cache manager instance.
     */
    public function getCacheManager(): ?ToonCacheManager
    {
        return $this->cacheManager;
    }

    /**
     * Encode data to TOON format.
     *
     * @param  array<mixed>  $data
     * @param  int|null  $ttl
     * @return string
     */
    public function encode(array $data, ?int $ttl = null): string
    {
        if ($this->isOperationCached('encode') && $this->cacheManager !== null) {
            $key = $this->cacheManager->generateKey($data);

            return $this->cacheManager->remember($key, function () use ($data): string {
                return Toon::encode($data);
            }, $ttl);
        }

        return Toon::encode($data);
    }

    /**
     * Decode TOON format to array.
     *
     * @param  int|null  $ttl
     * @return array<mixed>
     */
    public function decode(string $toon, ?int $ttl = null): array
    {
        if ($this->isOperationCached('decode') && $this->cacheManager !== null) {
            $key = $this->cacheManager->generateKey($toon);

            return $this->cacheManager->remember($key, function () use ($toon): array {
                return Toon::decode($toon);
            }, $ttl);
        }

        return Toon::decode($toon);
    }

    /**
     * Convert Eloquent model to TOON.
     *
     * @param  int|null  $ttl
     */
    public function fromEloquent(Model $model, ?array $relations = null, ?int $ttl = null): string
    {
        if ($this->isOperationCached('eloquent') && $this->cacheManager !== null) {
            $key = $this->cacheManager->generateModelKey(
                $model::class,
                $model->getKey(),
                $relations
            );

            return $this->cacheManager->remember($key, function () use ($model, $relations): string {
                $converter = $this->converterFactory->createForModel($model, $relations);

                return $converter->toToon();
            }, $ttl);
        }

        $converter = $this->converterFactory->createForModel($model, $relations);

        return $converter->toToon();
    }

    /**
     * Convert Eloquent collection to TOON.
     *
     * @param  int|null  $ttl
     */
    public function fromEloquentCollection(EloquentCollection $collection, ?array $relations = null, ?int $ttl = null): string
    {
        if ($this->isOperationCached('collection') && $this->cacheManager !== null) {
            $modelKeys = $collection->pluck($collection->first()?->getKeyName() ?? 'id')->toArray();
            $key = 'collection:'.md5(serialize([
                'model' => $collection->first()?->getMorphClass() ?? 'unknown',
                'keys' => $modelKeys,
                'relations' => $relations,
            ]));

            return $this->cacheManager->remember($key, function () use ($collection, $relations): string {
                $converter = $this->converterFactory->createForEloquentCollection($collection, $relations);

                return $converter->toToon();
            }, $ttl);
        }

        $converter = $this->converterFactory->createForEloquentCollection($collection, $relations);

        return $converter->toToon();
    }

    /**
     * Convert Query Builder to TOON.
     *
     * @param  Builder|QueryBuilder  $query
     * @param  array<string>|null  $columns
     * @param  int|null  $ttl
     */
    public function fromQueryBuilder(Builder|QueryBuilder $query, ?array $columns = null, ?int $ttl = null): string
    {
        if ($this->isOperationCached('query_builder') && $this->cacheManager !== null) {
            $table = $query->getModel()?->getTable() ?? $query->from ?? 'unknown';
            $queryHash = md5((string) $query->toSql().serialize($query->getBindings()));
            $key = $this->cacheManager->generateQueryKey($table, $columns, $queryHash);

            return $this->cacheManager->remember($key, function () use ($query, $columns): string {
                $converter = $this->converterFactory->createForQueryBuilder($query, $columns);

                return $converter->toToon();
            }, $ttl);
        }

        $converter = $this->converterFactory->createForQueryBuilder($query, $columns);

        return $converter->toToon();
    }

    /**
     * Convert Collection to TOON.
     */
    public function fromCollection(Collection $collection): string
    {
        $converter = $this->converterFactory->createForCollection($collection);

        return $converter->toToon();
    }

    /**
     * Encode for LLM prompts.
     *
     * @param  array<mixed>  $data
     * @param  int|null  $ttl
     * @return string
     */
    public function forLlm(array $data, ?int $ttl = null): string
    {
        $encoder = new ToonEncoder();
        
        if ($this->isOperationCached('llm') && $this->cacheManager !== null) {
            $key = 'llm:'.$this->cacheManager->generateKey($data);

            return $this->cacheManager->remember($key, function () use ($data, $encoder): string {
                return $encoder->encode($data);
            }, $ttl);
        }

        return $encoder->encode($data);
    }

    /**
     * Decode LLM response.
     *
     * @return array<mixed>
     */
    public function fromLlm(string $toon): array
    {
        $decoder = new ToonDecoder();

        return $decoder->decode($toon);
    }

    /**
     * Decode LLM response with validation.
     *
     * @return array{data: array<mixed>, valid: bool, errors: array<string>}
     */
    public function fromLlmWithValidation(string $toon): array
    {
        $decoder = new ToonDecoder();

        return $decoder->decodeWithValidation($toon);
    }

    /**
     * Create a prompt builder.
     */
    public function prompt(): PromptBuilder
    {
        return new PromptBuilder();
    }

    /**
     * Validate TOON string.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    public function validate(string $toon): array
    {
        return $this->validationChain->validate($toon);
    }

    /**
     * Convert TOON to JSON.
     *
     * @param  int  $flags
     * @param  int|null  $ttl
     * @return string
     */
    public function toJson(string $toon, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE, ?int $ttl = null): string
    {
        if ($this->isOperationCached('json') && $this->cacheManager !== null) {
            $key = 'json:'.md5($toon.serialize($flags));

            return $this->cacheManager->remember($key, function () use ($toon, $flags): string {
                return JsonConverter::toJson($toon, $flags);
            }, $ttl);
        }

        return JsonConverter::toJson($toon, $flags);
    }

    /**
     * Convert JSON to TOON.
     *
     * @param  int  $depth
     * @return string
     */
    public function fromJson(string $json, int $depth = 512): string
    {
        return JsonConverter::fromJson($json, $depth);
    }

    /**
     * Convert TOON to XML.
     *
     * @param  string  $rootElement
     * @param  string  $version
     * @param  string  $encoding
     * @param  int|null  $ttl
     * @return string
     */
    public function toXml(
        string $toon,
        string $rootElement = 'root',
        string $version = '1.0',
        string $encoding = 'UTF-8',
        ?int $ttl = null
    ): string {
        if ($this->isOperationCached('xml') && $this->cacheManager !== null) {
            $key = 'xml:'.md5($toon.$rootElement.$version.$encoding);

            return $this->cacheManager->remember($key, function () use ($toon, $rootElement, $version, $encoding): string {
                return XmlConverter::toXml($toon, $rootElement, $version, $encoding);
            }, $ttl);
        }

        return XmlConverter::toXml($toon, $rootElement, $version, $encoding);
    }

    /**
     * Convert XML to TOON.
     *
     * @param  int|null  $ttl
     * @return string
     */
    public function fromXml(string $xml, ?int $ttl = null): string
    {
        if ($this->isOperationCached('xml') && $this->cacheManager !== null) {
            $key = 'xml_from:'.md5($xml);

            return $this->cacheManager->remember($key, function () use ($xml): string {
                return XmlConverter::fromXml($xml);
            }, $ttl);
        }

        return XmlConverter::fromXml($xml);
    }

    /**
     * Convert TOON to YAML.
     *
     * @param  int  $inline
     * @param  int  $indent
     * @param  int  $flags
     * @param  int|null  $ttl
     * @return string
     */
    public function toYaml(
        string $toon,
        int $inline = 2,
        int $indent = 2,
        int $flags = 0,
        ?int $ttl = null
    ): string {
        if ($this->isOperationCached('yaml') && $this->cacheManager !== null) {
            $key = 'yaml:'.md5($toon.serialize([$inline, $indent, $flags]));

            return $this->cacheManager->remember($key, function () use ($toon, $inline, $indent, $flags): string {
                return YamlConverter::toYaml($toon, $inline, $indent, $flags);
            }, $ttl);
        }

        return YamlConverter::toYaml($toon, $inline, $indent, $flags);
    }

    /**
     * Convert YAML to TOON.
     *
     * @param  int  $flags
     * @param  int|null  $ttl
     * @return string
     */
    public function fromYaml(string $yaml, int $flags = 0, ?int $ttl = null): string
    {
        if ($this->isOperationCached('yaml') && $this->cacheManager !== null) {
            $key = 'yaml_from:'.md5($yaml.serialize($flags));

            return $this->cacheManager->remember($key, function () use ($yaml, $flags): string {
                return YamlConverter::fromYaml($yaml, $flags);
            }, $ttl);
        }

        return YamlConverter::fromYaml($yaml, $flags);
    }

    /**
     * Convert TOON to CSV.
     *
     * @param  string  $delimiter
     * @param  string  $enclosure
     * @param  string  $escape
     * @param  bool  $includeHeaders
     * @param  int|null  $ttl
     * @return string
     */
    public function toCsv(
        string $toon,
        string $delimiter = ',',
        string $enclosure = '"',
        string $escape = '\\',
        bool $includeHeaders = true,
        ?int $ttl = null
    ): string {
        if ($this->isOperationCached('csv') && $this->cacheManager !== null) {
            $key = 'csv:'.md5($toon.serialize([$delimiter, $enclosure, $escape, $includeHeaders]));

            return $this->cacheManager->remember($key, function () use ($toon, $delimiter, $enclosure, $escape, $includeHeaders): string {
                return CsvConverter::toCsv($toon, $delimiter, $enclosure, $escape, $includeHeaders);
            }, $ttl);
        }

        return CsvConverter::toCsv($toon, $delimiter, $enclosure, $escape, $includeHeaders);
    }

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
    ): string {
        return CsvConverter::fromCsv($csv, $delimiter, $enclosure, $escape);
    }

    /**
     * Convert TOON to XLSX.
     *
     * @param  bool  $includeHeaders
     * @param  string  $sheetName
     * @param  int|null  $ttl
     * @return string Base64 encoded XLSX content
     */
    public function toXlsx(
        string $toon,
        bool $includeHeaders = true,
        string $sheetName = 'Sheet1',
        ?int $ttl = null
    ): string {
        if ($this->isOperationCached('xlsx') && $this->cacheManager !== null) {
            $key = 'xlsx:'.md5($toon.serialize([$includeHeaders, $sheetName]));

            return $this->cacheManager->remember($key, function () use ($toon, $includeHeaders, $sheetName): string {
                return XlsxConverter::toXlsx($toon, $includeHeaders, $sheetName);
            }, $ttl);
        }

        return XlsxConverter::toXlsx($toon, $includeHeaders, $sheetName);
    }

    /**
     * Convert XLSX to TOON.
     *
     * @param  string  $xlsxPath Path to XLSX file or base64 encoded content
     * @param  string|null  $sheetName Optional sheet name to read
     * @param  int|null  $ttl
     * @return string
     */
    public function fromXlsx(
        string $xlsxPath,
        ?string $sheetName = null,
        ?int $ttl = null
    ): string {
        if ($this->isOperationCached('xlsx') && $this->cacheManager !== null) {
            $key = 'xlsx_from:'.md5($xlsxPath.($sheetName ?? ''));

            return $this->cacheManager->remember($key, function () use ($xlsxPath, $sheetName): string {
                return XlsxConverter::fromXlsx($xlsxPath, $sheetName);
            }, $ttl);
        }

        return XlsxConverter::fromXlsx($xlsxPath, $sheetName);
    }

    /**
     * Clear all TOON cache entries.
     *
     * @return bool
     */
    public function clearCache(): bool
    {
        if ($this->cacheManager === null) {
            return false;
        }

        return $this->cacheManager->flush();
    }

    /**
     * Clear cache for specific key.
     *
     * @param  string  $key
     * @return bool
     */
    public function forgetCache(string $key): bool
    {
        if ($this->cacheManager === null) {
            return false;
        }

        return $this->cacheManager->forget($key);
    }

    /**
     * Get cached value.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function getCache(string $key, mixed $default = null): mixed
    {
        if ($this->cacheManager === null) {
            return $default;
        }

        return $this->cacheManager->get($key, $default);
    }

    /**
     * Store value in cache.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @param  int|null  $ttl
     * @return bool
     */
    public function putCache(string $key, mixed $value, ?int $ttl = null): bool
    {
        if ($this->cacheManager === null) {
            return false;
        }

        return $this->cacheManager->put($key, $value, $ttl);
    }
}


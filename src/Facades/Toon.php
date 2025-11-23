<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Facades;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;
use LaravelPlus\Toon\Contracts\ToonManagerInterface;
use LaravelPlus\Toon\Llm\PromptBuilder;
use LaravelPlus\Toon\ToonManager;

/**
 * Facade for TOON operations.
 *
 * @method static string encode(array $data, ?int $ttl = null)
 * @method static array decode(string $toon, ?int $ttl = null)
 * @method static string fromEloquent(Model $model, ?array $relations = null, ?int $ttl = null)
 * @method static string fromEloquentCollection(EloquentCollection $collection, ?array $relations = null, ?int $ttl = null)
 * @method static string fromQueryBuilder(Builder|QueryBuilder $query, ?array $columns = null, ?int $ttl = null)
 * @method static string fromCollection(Collection $collection)
 * @method static string forLlm(array $data, ?int $ttl = null)
 * @method static array fromLlm(string $toon)
 * @method static array fromLlmWithValidation(string $toon)
 * @method static PromptBuilder prompt()
 * @method static array validate(string $toon)
 * @method static string toJson(string $toon, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE, ?int $ttl = null)
 * @method static string fromJson(string $json, int $depth = 512)
 * @method static string toXml(string $toon, string $rootElement = 'root', string $version = '1.0', string $encoding = 'UTF-8', ?int $ttl = null)
 * @method static string fromXml(string $xml, ?int $ttl = null)
 * @method static string toYaml(string $toon, int $inline = 2, int $indent = 2, int $flags = 0, ?int $ttl = null)
 * @method static string fromYaml(string $yaml, int $flags = 0, ?int $ttl = null)
 * @method static string toCsv(string $toon, string $delimiter = ',', string $enclosure = '"', string $escape = '\\', bool $includeHeaders = true, ?int $ttl = null)
 * @method static string fromCsv(string $csv, string $delimiter = ',', string $enclosure = '"', string $escape = '\\')
 * @method static string toXlsx(string $toon, bool $includeHeaders = true, string $sheetName = 'Sheet1', ?int $ttl = null)
 * @method static string fromXlsx(string $xlsxPath, ?string $sheetName = null, ?int $ttl = null)
 * @method static bool clearCache()
 * @method static bool forgetCache(string $key)
 * @method static mixed getCache(string $key, mixed $default = null)
 * @method static bool putCache(string $key, mixed $value, ?int $ttl = null)
 * @method static \LaravelPlus\Toon\Cache\ToonCacheManager|null getCacheManager()
 */
final class Toon extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return ToonManagerInterface::class;
    }
}


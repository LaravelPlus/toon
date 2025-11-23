<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | TOON Format Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for TOON encoding and decoding.
    |
    */

    'encoding' => [
        /*
        |--------------------------------------------------------------------------
        | Tabular Array Threshold
        |--------------------------------------------------------------------------
        |
        | Minimum number of items in an array before using tabular format.
        | Tabular format is more compact for uniform arrays of objects.
        |
        */
        'tabular_threshold' => 2,

        /*
        |--------------------------------------------------------------------------
        | Maximum Depth
        |--------------------------------------------------------------------------
        |
        | Maximum nesting depth for encoding. Prevents infinite recursion.
        |
        */
        'max_depth' => 100,
    ],

    'llm' => [
        /*
        |--------------------------------------------------------------------------
        | Validate Array Lengths
        |--------------------------------------------------------------------------
        |
        | Whether to validate array length declarations when decoding.
        |
        */
        'validate_array_lengths' => true,

        /*
        |--------------------------------------------------------------------------
        | Validate Field Counts
        |--------------------------------------------------------------------------
        |
        | Whether to validate field counts in tabular arrays when decoding.
        |
        */
        'validate_field_counts' => true,
    ],

    'cache' => [
        /*
        |--------------------------------------------------------------------------
        | Cache Enabled
        |--------------------------------------------------------------------------
        |
        | Whether caching is enabled for TOON operations.
        |
        */
        'enabled' => env('TOON_CACHE_ENABLED', true),

        /*
        |--------------------------------------------------------------------------
        | Cache Store
        |--------------------------------------------------------------------------
        |
        | The cache store to use. Supported: file, database, array, redis
        | Set to null to use the default cache store.
        |
        */
        'store' => env('TOON_CACHE_STORE', null),

        /*
        |--------------------------------------------------------------------------
        | Cache Prefix
        |--------------------------------------------------------------------------
        |
        | Prefix for all TOON cache keys.
        |
        */
        'prefix' => env('TOON_CACHE_PREFIX', 'toon:'),

        /*
        |--------------------------------------------------------------------------
        | Default TTL
        |--------------------------------------------------------------------------
        |
        | Default time-to-live in seconds for cached entries.
        | Set to null for forever caching.
        |
        */
        'ttl' => env('TOON_CACHE_TTL', 3600),

        /*
        |--------------------------------------------------------------------------
        | Cache Operations
        |--------------------------------------------------------------------------
        |
        | Configure which operations should be cached.
        |
        */
        'operations' => [
            'encode' => env('TOON_CACHE_ENCODE', true),
            'decode' => env('TOON_CACHE_DECODE', false),
            'eloquent' => env('TOON_CACHE_ELOQUENT', true),
            'collection' => env('TOON_CACHE_COLLECTION', true),
            'query_builder' => env('TOON_CACHE_QUERY_BUILDER', true),
            'llm' => env('TOON_CACHE_LLM', true),
            'json' => env('TOON_CACHE_JSON', false),
            'xml' => env('TOON_CACHE_XML', false),
        ],
    ],
];


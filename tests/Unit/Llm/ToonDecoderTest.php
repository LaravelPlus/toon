<?php

declare(strict_types=1);

use LaravelPlus\Toon\Llm\ToonDecoder;

test('decodes llm response', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $decoder = new ToonDecoder();
    $data = $decoder->decode($toon);
    expect($data)->toBeArray();
    expect($data['users'])->toHaveCount(2);
});

test('decodes with validation', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $decoder = new ToonDecoder();
    $result = $decoder->decodeWithValidation($toon);
    expect($result)->toHaveKeys(['data', 'valid', 'errors']);
    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('detects array length mismatch', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
TOON;

    $decoder = new ToonDecoder();
    $result = $decoder->decodeWithValidation($toon);
    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
});

test('fixes common formatting issues', function () {
    $decoder = new ToonDecoder();
    $toon = "users[2]{id,name}:\n  1,Alice,\n  2,Bob\n";
    $fixed = $decoder->fix($toon);

    expect($fixed)->not->toContain(',\n');
});


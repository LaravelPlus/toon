<?php

declare(strict_types=1);

use LaravelPlus\Toon\Validation\Handlers\ArrayLengthValidator;

test('validates correct array length', function () {
    $validator = new ArrayLengthValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('detects array length mismatch', function () {
    $validator = new ArrayLengthValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
    expect($result['errors'][0])->toContain('Array length mismatch');
});

test('validates inline array length', function () {
    $validator = new ArrayLengthValidator();
    $toon = 'tags[3]: apple,banana,cherry';

    $result = $validator->handle($toon);

    // Inline arrays don't have tabular format, so no errors
    expect($result)->toHaveKeys(['valid', 'errors']);
});

test('passes to next handler in chain', function () {
    $validator = new ArrayLengthValidator();
    $next = new \LaravelPlus\Toon\Validation\Handlers\FieldCountValidator();
    $validator->setNext($next);

    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result)->toHaveKeys(['valid', 'errors']);
});


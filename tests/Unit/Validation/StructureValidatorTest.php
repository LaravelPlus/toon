<?php

declare(strict_types=1);

use LaravelPlus\Toon\Validation\Handlers\StructureValidator;

test('validates correct structure', function () {
    $validator = new StructureValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
context:
  task: Test
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('detects invalid indent jump', function () {
    $validator = new StructureValidator();
    $toon = <<<'TOON'
users[1]{id,name}:
      1,Alice
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
    expect($result['errors'][0])->toContain('Invalid indent jump');
});

test('validates nested structure', function () {
    $validator = new StructureValidator();
    $toon = <<<'TOON'
user:
  name: Alice
  profile:
    bio: Developer
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
});

test('handles empty toon', function () {
    $validator = new StructureValidator();
    $toon = '';

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
});

test('passes to next handler in chain', function () {
    $validator = new StructureValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result)->toHaveKeys(['valid', 'errors']);
});


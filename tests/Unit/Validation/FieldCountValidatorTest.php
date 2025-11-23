<?php

declare(strict_types=1);

use LaravelPlus\Toon\Validation\Handlers\FieldCountValidator;

test('validates correct field count', function () {
    $validator = new FieldCountValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('detects field count mismatch', function () {
    $validator = new FieldCountValidator();
    $toon = <<<'TOON'
users[1]{id,name}:
  1
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
    expect($result['errors'][0])->toContain('Field count mismatch');
});

test('validates multiple tabular arrays', function () {
    $validator = new FieldCountValidator();
    $toon = <<<'TOON'
users[1]{id,name}:
  1,Alice
posts[1]{id,title}:
  1,Post
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
});

test('passes to next handler in chain', function () {
    $validator = new FieldCountValidator();
    $next = new \LaravelPlus\Toon\Validation\Handlers\StructureValidator();
    $validator->setNext($next);

    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result)->toHaveKeys(['valid', 'errors']);
});


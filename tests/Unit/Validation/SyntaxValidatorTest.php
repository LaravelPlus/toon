<?php

declare(strict_types=1);

use LaravelPlus\Toon\Validation\Handlers\SyntaxValidator;

test('validates valid toon syntax', function () {
    $validator = new SyntaxValidator();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('detects invalid toon syntax', function () {
    $validator = new SyntaxValidator();
    $toon = 'invalid toon format {[}';

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
    expect($result['errors'][0])->toContain('Decoding failed');
});

test('passes to next handler in chain', function () {
    $validator = new SyntaxValidator();
    $next = new \LaravelPlus\Toon\Validation\Handlers\ArrayLengthValidator();
    $validator->setNext($next);

    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $validator->handle($toon);

    expect($result)->toHaveKeys(['valid', 'errors']);
});

test('handles empty toon string', function () {
    $validator = new SyntaxValidator();
    $toon = '';

    $result = $validator->handle($toon);

    expect($result['valid'])->toBeTrue();
});


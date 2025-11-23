<?php

declare(strict_types=1);

use LaravelPlus\Toon\Validation\ValidationChain;

test('validates valid toon string', function () {
    $chain = new ValidationChain();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $result = $chain->validate($toon);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('validates invalid toon string', function () {
    $chain = new ValidationChain();
    $toon = 'invalid toon format {[}';

    $result = $chain->validate($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
});

test('validates toon with array length mismatch', function () {
    $chain = new ValidationChain();
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
TOON;

    $result = $chain->validate($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
});

test('validates toon with field count mismatch', function () {
    $chain = new ValidationChain();
    $toon = <<<'TOON'
users[1]{id,name}:
  1
TOON;

    $result = $chain->validate($toon);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
});

test('validates complex nested toon', function () {
    $chain = new ValidationChain();
    $toon = <<<'TOON'
context:
  task: Test
  location: NYC
users[2]{id,name}:
  1,Alice
  2,Bob
tags[2]: php,laravel
TOON;

    $result = $chain->validate($toon);

    expect($result['valid'])->toBeTrue();
});


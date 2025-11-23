<?php

declare(strict_types=1);

use LaravelPlus\Toon\ToonManager;

test('encodes and decodes data', function () {
    $manager = new ToonManager();
    $data = ['key' => 'value'];

    $toon = $manager->encode($data);
    $decoded = $manager->decode($toon);

    expect($decoded)->toBe($data);
});

test('encodes for llm', function () {
    $manager = new ToonManager();
    $data = ['users' => [['id' => 1, 'name' => 'Alice']]];

    $toon = $manager->forLlm($data);
    expect($toon)->toBeString();
    expect($toon)->not->toBeEmpty();
});

test('decodes from llm', function () {
    $manager = new ToonManager();
    $toon = <<<'TOON'
users[1]{id,name}:
  1,Alice
TOON;

    $data = $manager->fromLlm($toon);
    expect($data)->toBeArray();
    expect($data['users'])->toHaveCount(1);
});

test('decodes from llm with validation', function () {
    $manager = new ToonManager();
    $toon = <<<'TOON'
users[1]{id,name}:
  1,Alice
TOON;

    $result = $manager->fromLlmWithValidation($toon);
    expect($result)->toHaveKeys(['data', 'valid', 'errors']);
    expect($result['valid'])->toBeTrue();
});

test('validates toon string', function () {
    $manager = new ToonManager();
    $data = ['users' => [['id' => 1]]];
    $toon = $manager->encode($data);

    $validation = $manager->validate($toon);
    expect($validation['valid'])->toBeTrue();
});

test('creates prompt builder', function () {
    $manager = new ToonManager();
    $builder = $manager->prompt();

    expect($builder)->toBeInstanceOf(\LaravelPlus\Toon\Llm\PromptBuilder::class);
});


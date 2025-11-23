<?php

declare(strict_types=1);

use LaravelPlus\Toon\Facades\Toon;

test('facade encodes data', function () {
    $data = ['key' => 'value'];
    $toon = Toon::encode($data);

    expect($toon)->toBeString();
    expect($toon)->not->toBeEmpty();
});

test('facade decodes data', function () {
    $toon = <<<'TOON'
key: value
TOON;

    $data = Toon::decode($toon);
    expect($data)->toBeArray();
    expect($data['key'])->toBe('value');
});

test('facade creates prompt builder', function () {
    $builder = Toon::prompt();
    expect($builder)->toBeInstanceOf(\LaravelPlus\Toon\Llm\PromptBuilder::class);
});


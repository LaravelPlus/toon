<?php

declare(strict_types=1);

test('toon helper encodes data', function () {
    $data = ['key' => 'value'];
    $toon = toon($data)->encode();

    expect($toon)->toBeString();
    expect($toon)->toContain('key');
    expect($toon)->toContain('value');
});

test('toon helper decodes data', function () {
    $toon = <<<'TOON'
key: value
TOON;

    $data = toon($toon)->decode();
    expect($data)->toBeArray();
    expect($data['key'])->toBe('value');
});

test('toon helper encodes without passing data', function () {
    $data = ['key' => 'value'];
    $toon = toon()->encode($data);

    expect($toon)->toBeString();
    expect($toon)->toContain('key');
});

test('toon helper decodes without passing data', function () {
    $toon = <<<'TOON'
key: value
TOON;

    $data = toon()->decode($toon);
    expect($data)->toBeArray();
    expect($data['key'])->toBe('value');
});

test('toon helper validates', function () {
    $data = ['users' => [['id' => 1, 'name' => 'Alice']]];
    $toon = toon($data)->encode();

    $validation = toon($toon)->validate();
    expect($validation['valid'])->toBeTrue();
});

test('toon helper for llm', function () {
    $data = ['users' => [['id' => 1, 'name' => 'Alice']]];
    $toon = toon($data)->forLlm();

    expect($toon)->toBeString();
    expect($toon)->not->toBeEmpty();
});

test('toon helper creates prompt builder', function () {
    $builder = toon()->prompt();
    expect($builder)->toBeInstanceOf(\LaravelPlus\Toon\Llm\PromptBuilder::class);
});


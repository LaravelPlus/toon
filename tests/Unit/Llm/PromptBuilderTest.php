<?php

declare(strict_types=1);

use LaravelPlus\Toon\Llm\PromptBuilder;

test('builds basic prompt', function () {
    $builder = new PromptBuilder();
    $prompt = $builder
        ->system('You are a helpful assistant')
        ->user('What is the data?')
        ->withData(['key' => 'value'])
        ->build();

    expect($prompt)->toContain('System:');
    expect($prompt)->toContain('User:');
    expect($prompt)->toContain('Data (TOON format)');
});

test('builds prompt without instructions', function () {
    $builder = new PromptBuilder();
    $prompt = $builder
        ->withInstructions(false)
        ->withData(['key' => 'value'])
        ->build();

    expect($prompt)->not->toContain('TOON format');
});

test('builds analysis prompt', function () {
    $builder = new PromptBuilder();
    $prompt = $builder->forAnalysis('What trends do you see?', ['data' => [1, 2, 3]]);

    expect($prompt)->toContain('data analyst');
    expect($prompt)->toContain('What trends do you see?');
});

test('builds transformation prompt', function () {
    $builder = new PromptBuilder();
    $prompt = $builder->forTransformation('Convert to JSON', ['data' => [1, 2, 3]]);

    expect($prompt)->toContain('data transformation');
    expect($prompt)->toContain('Convert to JSON');
});

test('builds extraction prompt', function () {
    $builder = new PromptBuilder();
    $prompt = $builder->forExtraction('Extract names', ['users' => [['name' => 'Alice']]]);

    expect($prompt)->toContain('data extraction');
    expect($prompt)->toContain('Extract names');
});


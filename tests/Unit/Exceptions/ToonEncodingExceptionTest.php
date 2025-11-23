<?php

declare(strict_types=1);

use LaravelPlus\Toon\Exceptions\ToonEncodingException;

test('can instantiate encoding exception', function () {
    $exception = new ToonEncodingException();

    expect($exception)->toBeInstanceOf(ToonEncodingException::class);
    expect($exception)->toBeInstanceOf(\Exception::class);
});

test('can instantiate encoding exception with message', function () {
    $exception = new ToonEncodingException('Encoding failed');

    expect($exception->getMessage())->toBe('Encoding failed');
});

test('can instantiate encoding exception with message and code', function () {
    $exception = new ToonEncodingException('Encoding failed', 500);

    expect($exception->getMessage())->toBe('Encoding failed');
    expect($exception->getCode())->toBe(500);
});

test('can instantiate encoding exception with previous exception', function () {
    $previous = new \Exception('Previous error');
    $exception = new ToonEncodingException('Encoding failed', 0, $previous);

    expect($exception->getPrevious())->toBe($previous);
});


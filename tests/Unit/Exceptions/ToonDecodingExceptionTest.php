<?php

declare(strict_types=1);

use LaravelPlus\Toon\Exceptions\ToonDecodingException;

test('can instantiate decoding exception', function () {
    $exception = new ToonDecodingException();

    expect($exception)->toBeInstanceOf(ToonDecodingException::class);
    expect($exception)->toBeInstanceOf(\Exception::class);
});

test('can instantiate decoding exception with message', function () {
    $exception = new ToonDecodingException('Decoding failed');

    expect($exception->getMessage())->toBe('Decoding failed');
});

test('can instantiate decoding exception with message and code', function () {
    $exception = new ToonDecodingException('Decoding failed', 500);

    expect($exception->getMessage())->toBe('Decoding failed');
    expect($exception->getCode())->toBe(500);
});

test('can instantiate decoding exception with previous exception', function () {
    $previous = new \Exception('Previous error');
    $exception = new ToonDecodingException('Decoding failed', 0, $previous);

    expect($exception->getPrevious())->toBe($previous);
});


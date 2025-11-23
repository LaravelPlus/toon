<?php

declare(strict_types=1);

use LaravelPlus\Toon\Encoding\Strategies\ScalarEncodingStrategy;
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

test('can encode non-array values', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->canEncode('string'))->toBeTrue();
    expect($strategy->canEncode(42))->toBeTrue();
    expect($strategy->canEncode(true))->toBeTrue();
    expect($strategy->canEncode(null))->toBeTrue();
});

test('cannot encode array', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->canEncode([]))->toBeFalse();
});

test('encodes null value', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(null))->toBe('null');
});

test('encodes boolean values', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(true))->toBe('true');
    expect($strategy->encode(false))->toBe('false');
});

test('encodes integer values', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(42))->toBe('42');
    expect($strategy->encode(-10))->toBe('-10');
});

test('encodes float values', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(3.14))->toBe('3.14');
    expect($strategy->encode(-0.5))->toBe('-0.5');
});

test('encodes simple string', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode('hello'))->toBe('hello');
});

test('encodes string with special characters', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode('hello, world'))->toBe('"hello, world"');
    expect($strategy->encode('test"value'))->toBe('"test\\"value"');
});

test('encodes empty string', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(''))->toBe('""');
});

test('encodes string with reserved words', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode('true'))->toBe('"true"');
    expect($strategy->encode('false'))->toBe('"false"');
    expect($strategy->encode('null'))->toBe('"null"');
});

test('encodes string with whitespace', function () {
    $strategy = new ScalarEncodingStrategy();

    expect($strategy->encode(' hello '))->toBe('" hello "');
    expect($strategy->encode("hello\nworld"))->toBe('"hello\nworld"');
});

test('throws exception for unsupported types', function () {
    $strategy = new ScalarEncodingStrategy();

    expect(fn () => $strategy->encode(new stdClass()))->toThrow(ToonEncodingException::class);
});


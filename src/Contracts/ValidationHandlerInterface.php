<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for validation handlers in the chain of responsibility.
 */
interface ValidationHandlerInterface
{
    /**
     * Set the next handler in the chain.
     */
    public function setNext(ValidationHandlerInterface $handler): ValidationHandlerInterface;

    /**
     * Handle validation.
     *
     * @param  string  $toon
     * @param  array<string>  $errors
     * @return array{valid: bool, errors: array<string>}
     */
    public function handle(string $toon, array $errors = []): array;
}


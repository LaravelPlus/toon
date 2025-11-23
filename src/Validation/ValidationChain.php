<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Validation;

use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;
use LaravelPlus\Toon\Validation\Handlers\ArrayLengthValidator;
use LaravelPlus\Toon\Validation\Handlers\FieldCountValidator;
use LaravelPlus\Toon\Validation\Handlers\StructureValidator;
use LaravelPlus\Toon\Validation\Handlers\SyntaxValidator;

/**
 * Validation chain for TOON validation.
 */
final class ValidationChain
{
    private readonly ValidationHandlerInterface $firstHandler;

    public function __construct()
    {
        // Build the chain - setNext returns the next handler, so we need to chain correctly
        $syntax = new SyntaxValidator();
        $arrayLength = new ArrayLengthValidator();
        $fieldCount = new FieldCountValidator();
        $structure = new StructureValidator();
        
        $syntax->setNext($arrayLength);
        $arrayLength->setNext($fieldCount);
        $fieldCount->setNext($structure);
        
        $this->firstHandler = $syntax;
    }

    /**
     * Validate TOON string.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    public function validate(string $toon): array
    {
        return $this->firstHandler->handle($toon);
    }
}


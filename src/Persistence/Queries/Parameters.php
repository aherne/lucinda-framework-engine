<?php

namespace Lucinda\Framework\Persistence\Queries;

use Lucinda\Framework\Exceptions\Persistence\Queries\ValidationException;
use Lucinda\SQL\DataType;

/**
 * Stores validated SQL parameter values together with their explicit binding
 * types.
 */
final class Parameters
{
    /**
     * Validated named bindings retained by this parameter collection
     *
     * @var array<string, array{value: mixed, type: DataType}>
     */
    private array $storage = [];
    /**
     * Validator normalizing values before they enter the binding collection
     */
    private ParametersValidator $validator;

    /**
     * Retains the validator used before each parameter is stored.
     *
     * @param Lucinda\Framework\Persistence\Queries\ParametersValidator
     * $validator Validator retained for subsequent value normalization.
     */
    public function __construct(
        ParametersValidator $validator = new ParametersValidator()
    ) {
        $this->validator = $validator;
    }

    /**
     * Validates and normalizes a parameter before storing or replacing its
     * binding.
     *
     * @param string $key Selected column or named parameter identifier.
     * @param mixed $value Value to validate without consuming stream content.
     * @param Lucinda\SQL\DataType $dataType Explicit expected SQL value type.
     * @return Lucinda\Framework\Persistence\Queries\Parameters Resolved set
     * produced by this parameters
     * @throws ValidationException If validation fails; existing storage is
     * unchanged.
     */
    public function set(
        string $key,
        mixed $value,
        DataType $dataType
    ): Parameters {
        $this->storage[$key] = [
            "value" => $this->validator->validate($value, $dataType),
            "type" => $dataType
            ];
        return $this;
    }

    /**
     * Returns the retained storage
     *
     * @return array<string, array{value: mixed, type: DataType}> Validated
     * named bindings retained by this parameter collection
     */
    public function getStorage(): array
    {
        return $this->storage;
    }
}

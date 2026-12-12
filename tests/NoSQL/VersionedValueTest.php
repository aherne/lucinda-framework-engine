<?php

namespace Test\Lucinda\Framework\NoSQL;

use Lucinda\Framework\NoSQL\VersionedValue;
use Lucinda\NoSQL\Exceptions\KeyNotFoundException;
use Lucinda\UnitTest\Result;

final class VersionedValueTest
{
    public function getKey(): Result
    {
        $value = new VersionedValue('logical:key', null, null, 0.0);
        return new Result($value->getKey() === 'logical:key', 'logical key');
    }

    public function exists(): array
    {
        return [
            new Result(
                !(new VersionedValue('key', null, null, 0.0))->exists(),
                'explicit absence'
            ),
            new Result(
                (new VersionedValue('key', null, 'v1', 0.0))->exists(),
                'stored null exists'
            ),
            new Result(
                (new VersionedValue('key', false, 'v2', 0.0))->exists(),
                'stored false exists'
            ),
        ];
    }

    public function getValue(): array
    {
        $results = [];
        foreach ([null, false, 0, "binary\0\xff", ['id' => 12]] as $payload) {
            $value = new VersionedValue('key', $payload, 'v1', 0.0);
            $results[] = new Result(
                $value->getValue() === $payload,
                'exact payload type'
            );
        }
        $missing = false;
        try {
            (new VersionedValue('key', null, null, 0.0))->getValue();
        } catch (KeyNotFoundException) {
            $missing = true;
        }
        $results[] = new Result($missing, 'absent value throws');
        return $results;
    }

    public function getVersion(): array
    {
        return [
            new Result(
                (new VersionedValue('key', 1, 'opaque', 0.0))->getVersion()
                    === 'opaque',
                'opaque version'
            ),
            new Result(
                (new VersionedValue('key', null, null, 0.0))->getVersion()
                    === null,
                'absence has no revision'
            ),
        ];
    }

    public function getExpiresAt(): Result
    {
        $value = new VersionedValue('key', 1, 'v1', 1234.125);
        return new Result(
            $value->getExpiresAt() === 1234.125,
            'exact deadline'
        );
    }

    public function encapsulation(): Result
    {
        $class = new \ReflectionClass(VersionedValue::class);
        $private = true;
        foreach ($class->getProperties() as $property) {
            $private = $private && $property->isPrivate();
        }
        return new Result(
            $class->isFinal() && $private,
            'final object with private fields'
        );
    }
}

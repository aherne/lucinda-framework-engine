<?php

namespace Test\Lucinda\Framework\NoSQL;

use Lucinda\Framework\NoSQL\StorageObservation;
use Lucinda\UnitTest\Result;

final class StorageObservationTest
{
    public function getKey(): Result
    {
        $value = new StorageObservation('physical:key', null, null);
        return new Result($value->getKey() === 'physical:key', 'physical key');
    }

    public function getValue(): array
    {
        return [
            new Result(
                (new StorageObservation('key', "x\0\xff", 't'))->getValue()
                    === "x\0\xff",
                'binary bytes'
            ),
            new Result(
                (new StorageObservation('key', null, null))->getValue()
                    === null,
                'native absence'
            ),
        ];
    }

    public function getToken(): array
    {
        $results = [];
        foreach ([null, 12, 12.5, 'opaque'] as $token) {
            $value = new StorageObservation('key', null, $token);
            $results[] = new Result(
                $value->getToken() === $token,
                'token type'
            );
        }
        return $results;
    }
}

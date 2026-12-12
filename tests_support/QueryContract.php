<?php

namespace Test\Lucinda\Framework\Support;

use Lucinda\Framework\Persistence\Queries\Query;
use Lucinda\SQL\DataType;
use Lucinda\UnitTest\Result;

/**
 * Shared assertions for routed queries without executing application data.
 */
abstract class QueryContract
{
    /**
     * Supplies query operations and expected SQL for the contract checks
     *
     * @return list<array{Query, array<string, array{value: mixed, type:
     * DataType}>, bool, string}> Ordered values assembled by this query
     * contract
     */
    abstract protected function cases(): array;

    /**
     * Returns the retained sql
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getSql(): array
    {
        $results = [];
        foreach (
            $this->cases() as [$query, $parameters, $selection, $fragment]
        ) {
            $sql = $query->getSql();
            $results[] = new Result(
                str_contains($sql, $fragment),
                'selects the expected SQL dialect'
            );
            preg_match_all('/(?<!:):[a-z_]+/', $sql, $matches);
            $expected = array_keys($parameters);
            $actual = array_values(array_unique($matches[0]));
            sort($expected);
            sort($actual);
            $results[] = new Result(
                $actual === $expected,
                'every placeholder has exactly one named binding'
            );
            foreach ($parameters as $parameter) {
                $value = $parameter['value'];
                if (is_string($value) && str_contains($value, "'")) {
                    $results[] = new Result(
                        !str_contains($sql, $value),
                        'runtime strings are bound rather than interpolated'
                    );
                }
            }
        }
        return $results;
    }

    /**
     * Returns the retained parameters
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getParameters(): array
    {
        $results = [];
        foreach ($this->cases() as [$query, $parameters]) {
            $results[] = new Result(
                $query->getParameters() === $parameters,
                'retains all runtime values and explicit SQL types'
            );
        }
        return $results;
    }

    /**
     * Checks whether selection applies to the current state
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function isSelection(): array
    {
        $results = [];
        foreach ($this->cases() as [$query, $parameters, $selection]) {
            $results[] = new Result(
                $query->isSelection() === $selection,
                'dispatches to the correct executor operation'
            );
        }
        return $results;
    }
}

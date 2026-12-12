<?php

namespace Test\Lucinda\Framework\Support;

use Lucinda\UnitTest\Result;

/**
 * Assertions shared by tests whose failure paths must retain their exception
 * types.
 */
final class Assertions
{
    /**
     * Returns a failed assertion when no exception or a different exception is
     * thrown.
     *
     * @param callable $operation Operation executed against the selected
     * dependency
     * @param string $exception Failure being rendered, wrapped or inspected
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result for the observed API behavior
     */
    public static function throws(
        callable $operation,
        string $exception,
        string $message
    ): Result {
        try {
            $operation();
        } catch (\Throwable $error) {
            return new Result(
                $error instanceof $exception,
                $message . ' (' . get_class($error) . ')'
            );
        }
        return new Result(false, $message . ' (no exception)');
    }
}

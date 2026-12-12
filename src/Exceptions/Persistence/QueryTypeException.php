<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports a generated operation sent to the wrong execution method.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class QueryTypeException extends \LogicException
{
}

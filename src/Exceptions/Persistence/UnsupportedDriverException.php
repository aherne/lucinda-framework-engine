<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports an SQL dialect that framework persistence cannot execute.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class UnsupportedDriverException extends \LogicException
{
}

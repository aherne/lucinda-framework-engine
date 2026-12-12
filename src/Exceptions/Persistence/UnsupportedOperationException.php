<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports a persistence operation unsupported by the selected backend.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class UnsupportedOperationException extends \LogicException
{
}

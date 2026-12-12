<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports incompatible transaction ownership or autocommit state.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class TransactionException extends \LogicException
{
}

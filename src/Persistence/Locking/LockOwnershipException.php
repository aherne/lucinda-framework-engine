<?php

namespace Lucinda\Framework\Persistence\Locking;

/**
 * Reports a lease or connection lock whose ownership has been lost.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class LockOwnershipException extends \RuntimeException
{
}

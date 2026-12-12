<?php

namespace Lucinda\Framework\Exceptions\Persistence\Locking;

use Lucinda\Framework\Persistence\Locking\Lock;

/**
 * Reports a lease or connection lock whose ownership has been lost.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class LockOwnershipException extends \RuntimeException
{
}

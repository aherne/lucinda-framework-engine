<?php

namespace Lucinda\Framework\Exceptions\Persistence\Locking;

use Lucinda\Framework\Persistence\Locking\Lock;

/**
 * Reports a lock operation attempted without an acquired lease.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class LockStateException extends \LogicException
{
}

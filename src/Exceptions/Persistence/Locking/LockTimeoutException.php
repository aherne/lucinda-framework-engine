<?php

namespace Lucinda\Framework\Exceptions\Persistence\Locking;

use Lucinda\Framework\Persistence\Locking\Lock;

/**
 * Reports expiration of the allowed lock acquisition period.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class LockTimeoutException extends \RuntimeException
{
}

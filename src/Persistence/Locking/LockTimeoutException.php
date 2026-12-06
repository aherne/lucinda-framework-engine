<?php

namespace Lucinda\Framework\Persistence\Locking;

/**
 * Reports expiration of the allowed lock acquisition period.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class LockTimeoutException extends \RuntimeException
{
}

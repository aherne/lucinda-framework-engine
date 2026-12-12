<?php

namespace Lucinda\Framework\Exceptions\NoSQL;

/**
 * Reports invalid atomic operation inputs or foreign observations.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class AtomicOperationException extends \InvalidArgumentException
{
}

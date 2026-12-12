<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports exhausted retries while atomically changing persistence state.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ContentionException extends \RuntimeException
{
}

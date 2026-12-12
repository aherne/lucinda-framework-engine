<?php

namespace Lucinda\Framework\Exceptions;

/**
 * Reports failure to obtain secure bytes for framework-owned state.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class RandomGenerationException extends \RuntimeException
{
}

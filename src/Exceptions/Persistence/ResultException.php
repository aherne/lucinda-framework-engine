<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports an incompatible result projection or map key type.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ResultException extends \UnexpectedValueException
{
}

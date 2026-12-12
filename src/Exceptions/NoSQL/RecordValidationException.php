<?php

namespace Lucinda\Framework\Exceptions\NoSQL;

/**
 * Reports invalid atomic record metadata or persisted payload fields.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class RecordValidationException extends \UnexpectedValueException
{
}

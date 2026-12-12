<?php

namespace Lucinda\Framework\Exceptions\Json;

/**
 * Reports JSON serialization failure at the framework boundary.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class EncodingException extends \JsonException
{
}

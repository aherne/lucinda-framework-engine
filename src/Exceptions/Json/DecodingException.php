<?php

namespace Lucinda\Framework\Exceptions\Json;

/**
 * Reports invalid JSON received by the framework decoder.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class DecodingException extends \JsonException
{
}

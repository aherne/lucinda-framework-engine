<?php

namespace Lucinda\Framework;

/**
 * Reports invalid framework configuration or persistence policy.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ConfigurationException extends \InvalidArgumentException
{
}

<?php

namespace Lucinda\Framework\OAuth2;

/**
 * Reports duplicate providers or invalid OAuth2 state configuration.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ConfigurationException extends \InvalidArgumentException
{
}

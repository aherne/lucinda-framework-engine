<?php

namespace Lucinda\Framework\Exceptions;

/**
 * Reports a requested service that application setup did not register.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ServiceNotFoundException extends \RuntimeException
{
}

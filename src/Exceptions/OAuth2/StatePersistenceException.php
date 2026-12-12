<?php

namespace Lucinda\Framework\Exceptions\OAuth2;

use Lucinda\Framework\OAuth2\State;

/**
 * Reports failure to persist the browser proof for OAuth2 state.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class StatePersistenceException extends \RuntimeException
{
}

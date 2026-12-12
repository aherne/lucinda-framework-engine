<?php

namespace Lucinda\Framework\Exceptions\Persistence;

/**
 * Reports failure to encrypt or authenticate persisted secret material.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class EncryptionException extends \UnexpectedValueException
{
}

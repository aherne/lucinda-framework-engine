<?php

namespace Lucinda\Framework\Persistence;

use Lucinda\Framework\Exceptions\Persistence\EncryptionException;
use Lucinda\Framework\Exceptions\RandomGenerationException;
use Lucinda\Framework\Exceptions\ConfigurationException;

/**
 * Encrypts and authenticates MFA secrets using one instance-owned private key
 *
 * The key is injected or loaded from MFA_ENCRYPTION_KEY as base64 of 32 bytes.
 * Ciphertexts include a fresh nonce and must authenticate before plaintext is
 * returned to the MFA operation.
 *
 * @internal
 */
final class SecretBox
{
    /** Secretbox key retained separately from persisted ciphertext */
    private string $key;

    /**
     * Captures the encryption key used by this MFA storage operation
     *
     * @param string|null $encodedKey Explicit base64 key or environment setting
     * @throws ConfigurationException If the key is missing or has an invalid
     * length
     */
    public function __construct(?string $encodedKey = null)
    {
        if ($encodedKey === null) {
            $encodedKey = getenv('MFA_ENCRYPTION_KEY');
            if ($encodedKey === false) {
                $encodedKey = '';
            }
        }
        $key = base64_decode($encodedKey, true);
        if ($key === false || strlen($key) !== 32) {
            throw new ConfigurationException(
                'MFA_ENCRYPTION_KEY must encode exactly 32 private bytes'
            );
        }
        $this->key = $key;
    }

    /**
     * Encrypts one TOTP secret using a freshly generated nonce
     *
     * @param string $secret Plaintext Base32 TOTP secret
     * @return string Base64 nonce and authenticated ciphertext
     * @throws RandomGenerationException If secure nonce generation fails
     * @throws EncryptionException If encryption fails
     */
    public function encrypt(string $secret): string
    {
        try {
            $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        } catch (\Random\RandomException $error) {
            throw new RandomGenerationException(
                'Cannot generate secure persistence state',
                0,
                $error
            );
        }
        try {
            $cipher = sodium_crypto_secretbox($secret, $nonce, $this->key);
        } catch (\SodiumException $error) {
            throw new EncryptionException('Cannot encrypt secret', 0, $error);
        }
        return base64_encode($nonce . $cipher);
    }

    /**
     * Authenticates a stored ciphertext before returning the TOTP secret
     *
     * @param string $encoded Base64 nonce and ciphertext from storage
     * @return string Authenticated plaintext Base32 TOTP secret
     * @throws EncryptionException If encoding or authentication fails
     */
    public function decrypt(string $encoded): string
    {
        $data = base64_decode($encoded, true);
        $nonceSize = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
        $minimumSize = $nonceSize + SODIUM_CRYPTO_SECRETBOX_MACBYTES;
        if ($data === false || strlen($data) < $minimumSize) {
            throw new EncryptionException('Invalid MFA ciphertext');
        }
        $nonce = substr($data, 0, $nonceSize);
        $cipher = substr($data, $nonceSize);
        try {
            $secret = sodium_crypto_secretbox_open($cipher, $nonce, $this->key);
        } catch (\SodiumException $error) {
            throw new EncryptionException('Cannot decrypt secret', 0, $error);
        }
        if ($secret === false) {
            throw new EncryptionException(
                'MFA ciphertext authentication failed'
            );
        }
        return $secret;
    }
}

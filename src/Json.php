<?php

namespace Lucinda\Framework;

use Lucinda\Framework\Exceptions\Json\EncodingException;
use Lucinda\Framework\Exceptions\Json\DecodingException;

/**
 * Encodes and decodes JSON with exception-based error handling
 *
 * Encoded output preserves Unicode characters, while decoded JSON is returned
 * as associative PHP data. Invalid values raise owned exceptions instead of
 * being represented by a false or null error sentinel.
 */
final class Json
{
    /**
     * Encodes a PHP value as JSON while preserving Unicode characters
     *
     * @param mixed $data Value to serialize
     * @return string Serialized JSON document
     * @throws EncodingException If the value cannot be represented as JSON
     */
    public function encode(mixed $data): string
    {
        try {
            return json_encode(
                $data,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $error) {
            throw new EncodingException('Cannot encode JSON', 0, $error);
        }
    }

    /**
     * Decodes a JSON document into associative PHP data
     *
     * JSON objects are represented as associative arrays and nested documents
     * may be at most 512 levels deep.
     *
     * @param string $json JSON document to parse
     * @return mixed Decoded scalar, array, or null value
     * @throws DecodingException If JSON is invalid or exceeds maximum depth
     */
    public function decode(string $json): mixed
    {
        try {
            return json_decode(
                $json,
                true,
                512,
                JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING
            );
        } catch (\JsonException $error) {
            throw new DecodingException('Cannot decode JSON', 0, $error);
        }
    }
}

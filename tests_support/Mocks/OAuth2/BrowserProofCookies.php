<?php

namespace Test\Lucinda\Framework\Support\Mocks\OAuth2;

use Test\Lucinda\Framework\Support\Mocks\OAuth2\BrowserProofCookies;

/**
 * Captures native cookie operations only while a State test is running.
 */
final class BrowserProofCookies
{
    /**
     * Whether the browser-proof cookie double permits cookie operations
     */
    public static bool $enabled = false;
    /**
     * Whether the cookie double simulates headers already being emitted
     */
    public static bool $headersSent = false;
    /**
     * Whether the browser-proof test double accepts cookie writes
     */
    public static bool $writeSucceeds = true;
    /**
     * Cookie writes captured by the browser-proof test double
     */
    public static array $writes = [];
}

namespace Lucinda\Framework\OAuth2;

use Test\Lucinda\Framework\Support\Mocks\OAuth2\BrowserProofCookies;

function headers_sent(): bool
{
    return BrowserProofCookies::$enabled
        ? BrowserProofCookies::$headersSent
        : \headers_sent();
}

function setcookie(string $name, string $value, array $options): bool
{
    if (
        !BrowserProofCookies::$enabled
    ) {
        return \setcookie($name, $value, $options);
    }
    BrowserProofCookies::$writes[] = [
        $name,
        $value,
        $options
    ];
    return BrowserProofCookies::$writeSucceeds;
}

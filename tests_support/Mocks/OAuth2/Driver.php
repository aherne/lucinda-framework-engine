<?php

namespace Test\Lucinda\Framework\Support\Mocks\OAuth2;

use Lucinda\UnitTest\Exceptions\FixtureException;
use Lucinda\OAuth2\AccessToken\Response as AccessTokenResponse;
use Lucinda\OAuth2\Driver as BaseDriver;
use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\UserInfo;
use Lucinda\OAuth2\UserInfo\Extractor;
use Lucinda\OAuth2\UserInfo\Requester;

/**
 * Supplies controlled OAuth2 driver responses to framework mapping tests
 */
final class Driver extends BaseDriver
{
    /**
     * Browser-bound correlation value for the authorization attempt
     */
    public string $state = "";
    /**
     * Authorization code returned by the provider redirect
     */
    public string $authorizationCode = "";
    /**
     * Access token authorizing the provider request
     */
    public string $accessToken = "";

    /**
     * Initializes the driver fixture and its retained inputs
     */
    public function __construct()
    {
    }

    /**
     * Returns the retained authorization code endpoint
     *
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     * @return string Controlled authorization URL returned by the provider
     * double
     */
    public function getAuthorizationCodeEndpoint(string $state = ""): string
    {
        $this->state = $state;

        return "https://provider.example/authorize?state=" . $state;
    }

    /**
     * Returns the retained access token
     *
     * @param string $authorizationCode Authorization code returned by the
     * provider redirect
     * @return AccessTokenResponse Access token authorizing the provider request
     */
    public function getAccessToken(
        string $authorizationCode
    ): AccessTokenResponse {
        $this->authorizationCode = $authorizationCode;

        return new AccessTokenResponse(["access_token" => "provider-token"]);
    }

    /**
     * Retrieves and normalizes the remote profile for the supplied access token
     *
     * @param string $accessToken Access token authorizing the provider request
     * @return UserInfo Account and authentication-stage information loaded by
     * persistence
     */
    public function getUserInfo(string $accessToken): UserInfo
    {
        $this->accessToken = $accessToken;

        return new UserInfo("remote-123", "Jane Doe", "jane@example.com");
    }

    /**
     * Creates the provider adapter used to decode OAuth2 responses
     *
     * @return ResponseWrapper Provider-specific response decoder
     * @throws FixtureException If the isolated test fixture cannot be arranged
     * or completed
     */
    protected function getResponseWrapper(): ResponseWrapper
    {
        throw new FixtureException("Not used by this test double");
    }

    /**
     * Creates the adapter that retrieves this provider's account profile
     *
     * @return Requester Provider profile request adapter
     * @throws FixtureException If the isolated test fixture cannot be arranged
     * or completed
     */
    protected function getUserInfoRequester(): Requester
    {
        throw new FixtureException("Not used by this test double");
    }

    /**
     * Creates the adapter that normalizes this provider's account profile
     *
     * @return Extractor Provider profile normalization adapter
     * @throws FixtureException If the isolated test fixture cannot be arranged
     * or completed
     */
    protected function getUserInfoExtractor(): Extractor
    {
        throw new FixtureException("Not used by this test double");
    }
}

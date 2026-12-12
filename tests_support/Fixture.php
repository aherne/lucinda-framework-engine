<?php

namespace Test\Lucinda\Framework\Support;

use Lucinda\UnitTest\Exceptions\FixtureException;
use Lucinda\STDOUT\Request;

/**
 * Builds fresh XML settings and controlled requests for the package tests
 */
final class Fixture
{
    private const XML_FILE = __DIR__ . '/../tests_config/fixtures.xml';

    /**
     * Parsed document containing the nodes to validate or render
     */
    private static ?\SimpleXMLElement $document = null;

    /**
     * Selects a fixture XML node without retaining its parent document
     *
     * @param string $fixture Fixture identifier selecting a named XML example
     * from the test catalog
     * @return \SimpleXMLElement Resolved node produced by this fixture
     * @throws FixtureException If the isolated test fixture cannot be arranged
     * or completed
     */
    public static function node(string $fixture): \SimpleXMLElement
    {
        if (!preg_match('/\A[a-z0-9-]+\z/', $fixture)) {
            throw new FixtureException(
                "Invalid XML test fixture name: " . $fixture
            );
        }

        $matches = self::document()->xpath("//*[@fixture='" . $fixture . "']");
        if (empty($matches)) {
            throw new FixtureException("Unknown XML test fixture: " . $fixture);
        }

        $xml = $matches[0]->asXML();
        if ($xml === false) {
            throw new FixtureException(
                "Unable to copy XML test fixture: " . $fixture
            );
        }

        $node = new \SimpleXMLElement($xml);
        unset($node["fixture"]);

        return $node;
    }

    /**
     * Builds a controlled HTTP request with optional authorization and
     * user-agent headers
     *
     * @param string $authorization Authorization header supplied to the
     * simulated web request
     * @param bool $withUserAgent Whether the simulated request includes a
     * user-agent header
     * @return Request Resolved web request produced by this fixture
     */
    public static function webRequest(
        string $authorization = "",
        bool $withUserAgent = true
    ): Request {
        $_GET = ["search" => "framework"];
        $_POST = [];
        $_FILES = [];
        $_SERVER = [
            "HTTP_HOST" => "www.example.com",
            "SERVER_ADMIN" => "",
            "SERVER_SOFTWARE" => "unit-test",
            "SERVER_NAME" => "www.example.com",
            "SERVER_ADDR" => "127.0.0.1",
            "SERVER_PORT" => "80",
            "REMOTE_ADDR" => "192.0.2.10",
            "REMOTE_PORT" => "54321",
            "REQUEST_SCHEME" => "http",
            "REQUEST_URI" => "/app/articles?search=framework",
            "REQUEST_METHOD" => "GET",
            "DOCUMENT_ROOT" => "/var/www",
            "SCRIPT_FILENAME" => "/var/www/app/index.php",
            "QUERY_STRING" => "search=framework"
        ];

        if ($authorization !== "") {
            $_SERVER["HTTP_AUTHORIZATION"] = $authorization;
        }
        if ($withUserAgent) {
            $_SERVER["HTTP_USER_AGENT"] = "Framework Engine Test";
        }

        return new Request();
    }

    /**
     * Loads or creates the XML or markup document used by the fixture
     *
     * @return \SimpleXMLElement Resolved document produced by this fixture
     * @throws FixtureException If the isolated test fixture cannot be arranged
     * or completed
     */
    private static function document(): \SimpleXMLElement
    {
        if (self::$document === null) {
            $document = simplexml_load_file(
                self::XML_FILE,
                \SimpleXMLElement::class,
                LIBXML_NONET
            );
            if ($document === false) {
                throw new FixtureException("Unable to load XML test fixtures");
            }
            self::$document = $document;
        }

        return self::$document;
    }
}

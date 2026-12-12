# Installed dependency compatibility fix

The engine source uses the Exceptions namespace layout, but several installed
dependency releases still declared exceptions at their previous locations.

The local installed copies were aligned with the engine:

- corrected stale abstract-MVC exception references in HTTP MVC;
- moved 40 remaining dependency exception definitions to Exceptions, with
  their dependent references and mirrored test namespaces;
- corrected inherited test-method discovery in the installed unit-test SDK;
- removed only generated empty overrides from 16 engine test files, restoring
  their existing inherited assertions;
- removed AtomicTestSession's dependency on an unavailable SDK test helper.

Validation: php test.php reports 665 passed, zero failed. No test scaffolding
was generated during the successful run. Changed PHP files pass syntax
checks, and git diff --check passes.

## Dependency packages patched locally

- lucinda/console
- lucinda/headers
- lucinda/logging
- lucinda/migrations
- lucinda/mvc
- lucinda/nosql-data-access
- lucinda/oauth2-client
- lucinda/queries
- lucinda/requester
- lucinda/security
- lucinda/sql-data-access
- lucinda/unit-testing

These vendor changes are local compatibility patches, not an upstream release.
The engine repository alone does not version these dependency files. A clean
Composer reinstall needs releases containing the same exception migration and
SDK inherited-test discovery fix; otherwise the original failures can return.

## Exception file moves

- vendor/lucinda/sql-data-access/src/ConnectionException.php -> vendor/lucinda/sql-data-access/src/Exceptions/ConnectionException.php
- vendor/lucinda/sql-data-access/src/TransactionException.php -> vendor/lucinda/sql-data-access/src/Exceptions/TransactionException.php
- vendor/lucinda/sql-data-access/src/Exception.php -> vendor/lucinda/sql-data-access/src/Exceptions/Exception.php
- vendor/lucinda/sql-data-access/src/ConfigurationException.php -> vendor/lucinda/sql-data-access/src/Exceptions/ConfigurationException.php
- vendor/lucinda/sql-data-access/src/StatementException.php -> vendor/lucinda/sql-data-access/src/Exceptions/StatementException.php
- vendor/lucinda/unit-testing/src/Exception.php -> vendor/lucinda/unit-testing/src/Exceptions/Exception.php
- vendor/lucinda/unit-testing/src/FixtureException.php -> vendor/lucinda/unit-testing/src/Exceptions/FixtureException.php
- vendor/lucinda/headers/src/UserException.php -> vendor/lucinda/headers/src/Exceptions/UserException.php
- vendor/lucinda/headers/src/ConfigurationException.php -> vendor/lucinda/headers/src/Exceptions/ConfigurationException.php
- vendor/lucinda/console/src/Exception.php -> vendor/lucinda/console/src/Exceptions/Exception.php
- vendor/lucinda/oauth2-client/src/Client/Exception.php -> vendor/lucinda/oauth2-client/src/Exceptions/Client/Exception.php
- vendor/lucinda/oauth2-client/src/Server/Exception.php -> vendor/lucinda/oauth2-client/src/Exceptions/Server/Exception.php
- vendor/lucinda/queries/src/Exception.php -> vendor/lucinda/queries/src/Exceptions/Exception.php
- vendor/lucinda/mvc/src/ControllerContractException.php -> vendor/lucinda/mvc/src/Exceptions/ControllerContractException.php
- vendor/lucinda/mvc/src/PathNotFoundException.php -> vendor/lucinda/mvc/src/Exceptions/PathNotFoundException.php
- vendor/lucinda/mvc/src/Validators/ValidationFailedException.php -> vendor/lucinda/mvc/src/Exceptions/Validators/ValidationFailedException.php
- vendor/lucinda/mvc/src/Request/UploadedFiles/Exception.php -> vendor/lucinda/mvc/src/Exceptions/Request/UploadedFiles/Exception.php
- vendor/lucinda/mvc/src/MethodNotAllowedException.php -> vendor/lucinda/mvc/src/Exceptions/MethodNotAllowedException.php
- vendor/lucinda/migrations/src/Exception.php -> vendor/lucinda/migrations/src/Exceptions/Exception.php
- vendor/lucinda/security/src/RandomGenerationException.php -> vendor/lucinda/security/src/Exceptions/RandomGenerationException.php
- vendor/lucinda/security/src/Security/Exception.php -> vendor/lucinda/security/src/Exceptions/Security/Exception.php
- vendor/lucinda/security/src/Configuration/Exception.php -> vendor/lucinda/security/src/Exceptions/Configuration/Exception.php
- vendor/lucinda/security/src/Token/RegenerationException.php -> vendor/lucinda/security/src/Exceptions/Token/RegenerationException.php
- vendor/lucinda/security/src/Token/ExpiredException.php -> vendor/lucinda/security/src/Exceptions/Token/ExpiredException.php
- vendor/lucinda/security/src/Token/ValidationException.php -> vendor/lucinda/security/src/Exceptions/Token/ValidationException.php
- vendor/lucinda/security/src/Token/EncodingException.php -> vendor/lucinda/security/src/Exceptions/Token/EncodingException.php
- vendor/lucinda/security/src/PersistenceDrivers/Session/HijackException.php -> vendor/lucinda/security/src/Exceptions/PersistenceDrivers/Session/HijackException.php
- vendor/lucinda/security/src/PersistenceDrivers/Exception.php -> vendor/lucinda/security/src/Exceptions/PersistenceDrivers/Exception.php
- vendor/lucinda/security/src/Packets/Exception.php -> vendor/lucinda/security/src/Exceptions/Packets/Exception.php
- vendor/lucinda/logging/src/WriteException.php -> vendor/lucinda/logging/src/Exceptions/WriteException.php
- vendor/lucinda/logging/src/ConfigurationException.php -> vendor/lucinda/logging/src/Exceptions/ConfigurationException.php
- vendor/lucinda/nosql-data-access/src/ConnectionException.php -> vendor/lucinda/nosql-data-access/src/Exceptions/ConnectionException.php
- vendor/lucinda/nosql-data-access/src/OperationFailedException.php -> vendor/lucinda/nosql-data-access/src/Exceptions/OperationFailedException.php
- vendor/lucinda/nosql-data-access/src/KeyNotFoundException.php -> vendor/lucinda/nosql-data-access/src/Exceptions/KeyNotFoundException.php
- vendor/lucinda/nosql-data-access/src/ConfigurationException.php -> vendor/lucinda/nosql-data-access/src/Exceptions/ConfigurationException.php
- vendor/lucinda/requester/src/Response/Exception.php -> vendor/lucinda/requester/src/Exceptions/Response/Exception.php
- vendor/lucinda/requester/src/FileNotFoundException.php -> vendor/lucinda/requester/src/Exceptions/FileNotFoundException.php
- vendor/lucinda/requester/src/Cookies/CookieFileException.php -> vendor/lucinda/requester/src/Exceptions/Cookies/CookieFileException.php
- vendor/lucinda/requester/src/Cookies/CookieHeaderException.php -> vendor/lucinda/requester/src/Exceptions/Cookies/CookieHeaderException.php
- vendor/lucinda/requester/src/Request/Exception.php -> vendor/lucinda/requester/src/Exceptions/Request/Exception.php

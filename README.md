# Lucinda Framework Engine

Lucinda Framework Engine joins the Lucinda libraries through typed adapters,
providers and lifecycle contracts. The project skeleton supplies the concrete
application policy; the engine supplies reusable integration objects.

Its goals are to:

- configure HTTP, console and error handling through one bootstrap contract;
- expose lazy, instance-owned connection providers as MVC facets;
- keep native storage operations inside executors and atomic adapters;
- share response, security, logging and persistence integration contracts.

## Basic input and output

![Application XML and lifecycle policy enter the engine; providers and adapters
connect library contracts and return facets, results and
responses.](docs/diagrams/readme-flow.svg)

| Input | Engine boundary | Output |
| --- | --- | --- |
| Root folder and application policy | `Bootstrap` | Configured front controllers |
| Parsed SQL / NoSQL XML | Connection providers | Reused connections or adapters |
| Generated operations and injected storage | Persistence executors | Typed read/write results |
| MVC session | `Session` | Web Security session implementation |
| HTTP request and rendered body | `AbstractCacheable` | Cache metadata |
| Error classification and throwable | `AbstractReporter` | Selected log output |

## Installation

```sh
composer require lucinda/framework-engine
```

Requires PHP 8.5 or newer and SimpleXML. Enable extensions required by the
selected libraries and backend: for example PDO, Redis, Memcached, APCu, cURL,
OpenSSL or Sodium. See [composer.json](composer.json).

## Bootstrap

Extend [Bootstrap](src/Bootstrap.php) to supply the error reporter, emergency
resolver, display policy, and HTTP/console event registration.

The constructor captures the application root. It does not run a controller.
Configure STDERR first, then select and run the stdout controller:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

$bootstrap = new App\Bootstrap(__DIR__);
$bootstrap->handleStderr(
    'xml/stderr',
    'xml/stderr/loggers',
    'xml/stderr/loggers-fatal',
    'xml/stderr/application'
);

if (PHP_SAPI === 'cli') {
    $bootstrap->handleStdoutConsole('xml/stdout')->run();
} else {
    $bootstrap->handleStdoutHttp('xml/stdout')->run();
}
```

Here `App\Bootstrap` is the application's concrete subclass. Bootstrap path
arguments omit `.xml`. `XmlDetector` appends that extension and reports a
missing or malformed document through `Exceptions\XmlException`.

## Connection providers

Both providers take one argument: the already selected application
`SimpleXMLElement`. Neither accepts an environment argument or reads an
environment-specific XML subtree.

```xml
<application>
    <sql>
        <server
            driver="mysql"
            host="127.0.0.1"
            username="application"
            password="REPLACE_ME"
            schema="application"
        />
    </sql>
    <nosql>
        <server driver="redis" host="127.0.0.1" port="6379" />
    </nosql>
</application>
```

```php
use Lucinda\Framework\NoSqlDriverProvider;
use Lucinda\Framework\SqlConnectionProvider;
use Lucinda\Framework\Persistence\NoSqlExecutor;
use Lucinda\Framework\Persistence\SqlExecutor;

$sqlProvider = new SqlConnectionProvider($xml);
$noSqlProvider = new NoSqlDriverProvider($xml);

$sql = new SqlExecutor($sqlProvider->getConnection());
$noSql = new NoSqlExecutor(
    $noSqlProvider->getAtomicDriver(),
    'my-application:'
);
```

Connections and drivers are created on first lookup and retained by their
provider. A missing section yields an empty provider; a present section requires
a server. A single server uses the empty lookup name. Multiple servers require
unique names; SQL names must be nonempty.

| Provider method | Result |
| --- | --- |
| `SqlConnectionProvider->getConnection($name = '')` | SQL library connection |
| `NoSqlDriverProvider->getDriver($name = '')` | Ordinary NoSQL library driver |
| `NoSqlDriverProvider->getAtomicDriver($name = '')` | Framework atomic adapter |

Redis, Valkey, Memcached and APCu atomic adapters live under
[src/NoSQL](src/NoSQL). Valkey uses the Redis protocol adapter. APCu shares
state within its cache domain and does not coordinate separate application
servers.

Project data-source listeners publish these providers as facets. Register those
listeners before dependent consumers. MVC's injector requires a registered facet
even when the constructor parameter is nullable or has a default value; publish
an empty provider when the integration is optional.

## Persistence boundaries

`SqlExecutor` requires a `Lucinda\SQL\Connection`. It prepares generated
`Persistence\Queries\Query` operations, binds their explicit types and returns
`Persistence\Results\Read` or `Write`. Coordinators call `begin()`, `commit()`
and `rollback()` explicitly on the shared executor.

`NoSqlExecutor` requires a `NoSQL\AtomicDriver`. Its optional second constructor
argument is a key prefix; otherwise it reads `PERSISTENCE_NAMESPACE` and falls
back to `framework:`. Executors do not load XML or discover NoSQL storage
through a registry.

`AtomicDriver` exposes versioned reads, compare-and-swap and compare-and-delete.
An unsuccessful comparison returns `false` so the owning operation can retry or
reject a stale owner. Native atomicity belongs to the backend adapter.

Cohesive operation objects own session leases, throttling windows, migration
ledgers and representation retention. Session lease metadata and payload share
one atomically replaced record. Stale owners cannot write, renew or delete a
successor's lease. SQL session storage and its default lock must share a
connection; the supplied lock supports MySQL and PostgreSQL.

See the skeleton's persistence guide for application DAO contracts and schema
installation. This package does not install application databases.

## Other integration contracts

- `Session` adapts an already owned MVC session to `Lucinda\WebSecurity\Session`.
  The consumer configures and starts it before security runs.
- `AbstractCacheable` has a final constructor taking a request and response
  bytes. Subclasses supply timestamp and ETag initialization. A subclass
  needing a later-injected dependency must defer dependent work until injection.
- `AbstractReporter` subclasses implement `isLoggable(ErrorType)` and
  `getLogger(ErrorType): Logger`. The classification is supplied to both.
- `LoggingRequestInformation` collects HTTP or console request metadata for
  the logging API.
- `Json` is an instance encoder/decoder. Invalid input raises
  `Exceptions\Json\EncodingException` or `DecodingException`; decoding returns
  associative data and preserves oversized integers as strings.
- `ServiceRegistry` remains an existing process-wide compatibility registry.
  Missing lookup raises `Exceptions\ServiceNotFoundException`. Explicitly
  injected storage is the persistence integration described above.

## Exceptions

Owned exceptions are grouped under `Lucinda\Framework\Exceptions`, preserving
the component hierarchy.

| Family | Meaning |
| --- | --- |
| `XmlException` / `ConfigurationException` | Missing or invalid application settings |
| `ServiceNotFoundException` | Compatibility service lookup failed |
| `RandomGenerationException` | Required random bytes could not be generated |
| `Json\*` | Encoding or decoding failed |
| `OAuth2\*` | Integration configuration or state persistence failed |
| `NoSQL\*` | Atomic operation or stored-record validation failed |
| `Persistence\*` | Query, result, transaction, encryption or backend failure |
| `Persistence\Locking\*` | Lock timeout, state or ownership failure |

Connection providers can also propagate the selected SQL or NoSQL library's
named exceptions. Error routes must use fully qualified names, including
`Exceptions`. See [src/Exceptions](src/Exceptions) for concrete types.

## Development

```sh
composer install
php test.php
```

Test classes mirror `src/` in `tests/`. Documented helpers, integration fixtures
and shared test bases use `Test\Lucinda\Framework\Support` in `tests_support/`.
Static fixtures and runner configuration live in `tests_config/`.

Storage fixtures use isolated test databases and private backend processes.
Review [tests_support](tests_support) before enabling integration tests; do not
substitute application endpoints. APCu checks must share the intended cache
domain.

## License

MIT.

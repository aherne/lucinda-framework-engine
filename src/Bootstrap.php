<?php

namespace Lucinda\Framework;

use Lucinda\MVC\EventScheduler;
use Lucinda\MVC\EventType;
use Lucinda\STDERR\FrontController as FrontControllerSTDERR;
use Lucinda\STDOUT\FrontController as FrontControllerHttp;
use Lucinda\ConsoleSTDOUT\FrontController as FrontControllerConsole;
use Lucinda\Framework\AbstractReporter;
use Lucinda\Project\EventListeners\Error as HttpErrorListener;
use Lucinda\Project\EventListeners\Console\Error as ConsoleErrorListener;
use Lucinda\STDERR\DisplayErrors;
use Lucinda\STDERR\FatalErrorResolver;

/**
 * Creates application front controllers using project-supplied error policies
 *
 * The root folder anchors configuration paths for this bootstrap instance.
 * Initialize STDERR before starting either STDOUT flow so startup failures can
 * use the configured error handler. Each STDOUT call creates its own listener
 * scheduler and returns a controller whose run() method the caller invokes.
 */
abstract class Bootstrap
{
    /** Application root retained for configuration and error resolution */
    protected string $rootFolder;

    /**
     * Captures the application root without starting any request lifecycle
     *
     * @param string $rootFolder Absolute application root directory
     */
    public function __construct(string $rootFolder)
    {
        $this->rootFolder = $rootFolder;
    }

    /**
     * Creates the project reporter used by the STDERR front controller
     *
     * @param string $loggersXmlPath Ordinary logger XML path relative to the
     * application root, without its extension
     * @param string $loggersFatalXmlPath Fatal logger XML path relative to the
     * application root, without its extension
     * @return AbstractReporter Reporter retained by the active error handler
     */
    abstract protected function getErrorReporter(
        string $loggersXmlPath,
        string $loggersFatalXmlPath
    ): AbstractReporter;

    /**
     * Creates the fallback renderer for failures inside normal error handling
     *
     * @param string $applicationXmlPath Application XML path relative to the
     * application root, without its extension
     * @return FatalErrorResolver Renderer retained by the active error handler
     */
    abstract protected function getFatalErrorResolver(
        string $applicationXmlPath,
    ): FatalErrorResolver;

    /**
     * Creates the project policy controlling diagnostic error details
     *
     * @return DisplayErrors Policy supplied to the active error handler
     */
    abstract protected function getDisplayErrors(): DisplayErrors;

    /**
     * Creates the error services and registers global PHP error handling
     *
     * The front controller installs exception, PHP error and shutdown handlers
     * during construction. Call this method before running a STDOUT controller.
     * The project factories determine how error configuration failures behave.
     *
     * @param string $mainXml Root STDERR XML path relative to the application
     * root, without its extension
     * @param string $loggersXmlPath Ordinary logger XML path relative to the
     * application root, without its extension
     * @param string $loggersFatalXmlPath Fatal logger XML path relative to the
     * application root, without its extension
     * @param string $applicationXmlPath Application XML path relative to the
     * application root, without its extension
     * @return void
     */
    final public function handleStderr(
        string $mainXml,
        string $loggersXmlPath,
        string $loggersFatalXmlPath,
        string $applicationXmlPath
    ): void {
        new FrontControllerSTDERR(
            $this->rootFolder . "/" . $mainXml . ".xml",
            $this->rootFolder,
            $this->getErrorReporter($loggersXmlPath, $loggersFatalXmlPath),
            $this->getFatalErrorResolver($applicationXmlPath),
            $this->getDisplayErrors()
        );
    }

    /**
     * Registers project listeners before constructing an HTTP front controller
     *
     * @param EventScheduler $eventScheduler New scheduler owned by this flow
     * @return void
     */
    abstract protected function setupStdoutHttpEvents(
        EventScheduler $eventScheduler
    ): void;

    /**
     * Creates an HTTP front controller with its project listener schedule
     *
     * Configuration loading and request processing begin when the caller runs
     * the returned controller. This method does not emit a response.
     *
     * @param string $mainXml Root STDOUT XML path relative to the application
     * root, without its extension
     * @return FrontControllerHttp Configured controller awaiting run()
     */
    final public function handleStdoutHttp(
        string $mainXml,
    ): FrontControllerHttp {
        $eventScheduler = new EventScheduler();
        $this->setupStdoutHttpEvents($eventScheduler);
        return new FrontControllerHttp(
            $this->rootFolder . "/" . $mainXml . ".xml",
            $eventScheduler
        );
    }

    /**
     * Registers project listeners before constructing a console controller
     *
     * @param EventScheduler $eventScheduler New scheduler owned by this flow
     * @return void
     */
    abstract protected function setupStdoutConsoleEvents(
        EventScheduler $eventScheduler
    ): void;

    /**
     * Creates a console front controller with its project listener schedule
     *
     * Configuration loading and command processing begin when the caller runs
     * the returned controller. This method does not emit a response.
     *
     * @param string $mainXml Root STDOUT XML path relative to the application
     * root, without its extension
     * @return FrontControllerConsole Configured controller awaiting run()
     */
    final public function handleStdoutConsole(
        string $mainXml,
    ): FrontControllerConsole {
        $eventScheduler = new EventScheduler();
        $this->setupStdoutConsoleEvents($eventScheduler);
        return new FrontControllerConsole(
            $this->rootFolder . "/" . $mainXml . ".xml",
            $eventScheduler
        );
    }
}

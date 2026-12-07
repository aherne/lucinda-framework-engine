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

abstract class Bootstrap
{
    protected string $rootFolder;

    public function __construct(string $rootFolder)
    {
        $this->rootFolder = $rootFolder;
    }

    abstract protected function getErrorReporter(
        string $loggersXmlPath,
        string $loggersFatalXmlPath
    ): AbstractReporter;

    abstract protected function getFatalErrorResolver(
        string $applicationXmlPath,
    ): FatalErrorResolver;

    abstract protected function getDisplayErrors(): DisplayErrors;

    public final function handleStderr(
        string $mainXml,
        string $loggersXmlPath,
        string $loggersFatalXmlPath,
        string $applicationXmlPath
    ): void
    {
        new FrontControllerSTDERR(
            $this->rootFolder."/".$mainXml.".xml", 
            $this->rootFolder,
            $this->getErrorReporter($loggersXmlPath, $loggersFatalXmlPath),
            $this->getFatalErrorResolver($applicationXmlPath),
            $this->getDisplayErrors();
        );
    }

    abstract protected function setupStdoutHttpEvents(
        EventScheduler $eventScheduler
    ): void;

    public final function handleStdoutHttp(
        string $mainXml,
    ): FrontControllerHttp
    {
        $eventScheduler = new EventScheduler();
        $this->setupStdoutHttpEvents($eventScheduler);
        return new FrontControllerHttp(
            $this->rootFolder."/".$mainXml.".xml",
            $eventScheduler
        );
    }

    abstract protected function setupStdoutConsoleEvents(
        EventScheduler $eventScheduler
    ): void;

    public final function handleStdoutConsole(
        string $mainXml,
    ): FrontControllerConsole
    {
        $eventScheduler = new EventScheduler();
        $this->setupStdoutConsoleEvents($eventScheduler);
        return new FrontControllerConsole(
            $this->rootFolder."/".$mainXml.".xml",
            $eventScheduler
        );
    }
}

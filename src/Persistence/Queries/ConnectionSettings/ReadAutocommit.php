<?php

namespace Lucinda\Framework\Persistence\Queries\ConnectionSettings;

use Lucinda\Query\Exceptions\Exception;
use Lucinda\Framework\Persistence\Queries\Query;
use Lucinda\Query\Vendor\MySQL\Select;

/**
 * Reads the connection autocommit setting
 *
 * Owns the generated statement and bound values for this operation.
 *
 * @internal
 */
final class ReadAutocommit extends Query
{
    /**
     * Builds the statement for this operation
     *
     * No runtime parameters are needed.
     */
    public function __construct()
    {
        $this->statement = new Select('DUAL');
        $this->setFields();
    }

    /**
     * Defines selected columns and expression aliases
     *
     * @throws Exception If a clause definition is invalid
     */
    private function setFields(): void
    {
        $fields = $this->statement->fields();
        $fields->add('@@autocommit', 'value');
    }
}

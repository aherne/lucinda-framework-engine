<?php

namespace Test\Lucinda\Framework\Support\Mocks;

use Lucinda\Framework\AbstractCacheable;

/**
 * Supplies controlled representation metadata to framework caching tests
 */
final class Cacheable extends AbstractCacheable
{
    /**
     * Updates the time setting used by this component
     *
     * @return void
     */
    protected function setTime(): void
    {
        $this->lastModifiedTime = 1700000000;
    }

    /**
     * Updates the etag setting used by this component
     *
     * @return void
     */
    protected function setEtag(): void
    {
        $this->etag = sha1(
            $this->request->getURI()->getPage() . "#" . $this->lastModifiedTime
        );
    }
}

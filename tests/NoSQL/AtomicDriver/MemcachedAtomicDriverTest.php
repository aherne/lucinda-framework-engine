<?php

namespace Test\Lucinda\Framework\NoSQL\AtomicDriver;

use Test\Lucinda\Framework\Support\AtomicAdapterTest;

final class MemcachedAtomicDriverTest extends AtomicAdapterTest
{
    protected function getBackend(): string
    {
        return 'memcached';
    }
}

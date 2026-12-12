<?php

namespace Test\Lucinda\Framework\NoSQL\AtomicDriver;

use Test\Lucinda\Framework\Support\AtomicAdapterTest;
use Test\Lucinda\Framework\Support\AtomicTestSession;
use Lucinda\UnitTest\Result;

final class RedisAtomicDriverTest extends AtomicAdapterTest
{
    protected function getBackend(): string
    {
        return 'redis';
    }

    public function valkey(): array
    {
        $session = new AtomicTestSession('valkey');
        return $session->run('contract');
    }
}

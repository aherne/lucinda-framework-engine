<?php

namespace Test\Lucinda\Framework\NoSQL;

use Test\Lucinda\Framework\Support\AtomicTestSession;

final class RepresentationStoreTest
{
    private AtomicTestSession $session;

    public function __construct()
    {
        $this->session = new AtomicTestSession('apcu');
    }

    public function getTime(): array
    {
        return $this->session->run('persistence:representation.getTime');
    }
}

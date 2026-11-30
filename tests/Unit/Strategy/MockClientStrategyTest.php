<?php

namespace tests\Http\Discovery\Unit\Strategy;

use Http\Client\HttpAsyncClient;
use Http\Client\HttpClient;
use Http\Discovery\Strategy\MockClientStrategy;
use PHPUnit\Framework\TestCase;

/**
 * @group NothingInstalled
 */
class MockClientStrategyTest extends TestCase
{
    public function testReturnsMockClient()
    {
        $candidates = MockClientStrategy::getCandidates(HttpClient::class);

        $this->assertIsArray($candidates);
        $this->assertCount(1, $candidates);
    }

    public function testReturnsMockClientForImplementedInterfaces()
    {
        $types = class_implements(HttpClient::class);
        if ([] === $types) {
            $this->markTestSkipped(HttpClient::class.' extends no other interface in this HTTPlug version.');
        }

        foreach ($types as $type) {
            $candidates = MockClientStrategy::getCandidates($type);

            $this->assertIsArray($candidates);
            $this->assertCount(1, $candidates);
        }
    }

    public function testReturnsMockClientAsAsync()
    {
        $candidates = MockClientStrategy::getCandidates(HttpAsyncClient::class);

        $this->assertIsArray($candidates);
        $this->assertCount(1, $candidates);
    }
}

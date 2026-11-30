<?php

namespace tests\Http\Discovery\Unit;

use Http\Client\HttpAsyncClient;
use Http\Discovery\ClassDiscovery;
use Http\Discovery\HttpAsyncClientDiscovery;
use Http\Discovery\NotFoundException;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Stub\HttpAsyncClientStub;

/**
 * @group NothingInstalled
 */
class HttpAsyncClientDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new HttpAsyncClientDiscovery());
    }

    public function testFindsAsyncHttpClient()
    {
        DiscoveryHelper::setClasses(HttpAsyncClient::class, [['class' => HttpAsyncClientStub::class, 'condition' => true]]);

        $this->assertInstanceOf(HttpAsyncClient::class, HttpAsyncClientDiscovery::find());
    }

    public function testThrowsExceptionWhenNotFound()
    {
        $this->expectException(NotFoundException::class);

        HttpAsyncClientDiscovery::find();
    }
}

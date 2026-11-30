<?php

namespace tests\Http\Discovery\Unit;

use Http\Client\HttpClient;
use Http\Discovery\ClassDiscovery;
use Http\Discovery\HttpClientDiscovery;
use Http\Discovery\NotFoundException;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Stub\HttpClientStub;
use tests\Http\Discovery\Unit\Stub\PSR18ClientStub;

/**
 * @group NothingInstalled
 */
class HttpClientDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new HttpClientDiscovery());
    }

    public function testFindsHttpClient()
    {
        // HTTPlug 2 extends the PSR-18 client, which declares a return type
        $class = $this->psr18IsInUse() ? PSR18ClientStub::class : HttpClientStub::class;
        DiscoveryHelper::setClasses(HttpClient::class, [['class' => $class, 'condition' => true]]);

        $this->assertInstanceOf(HttpClient::class, HttpClientDiscovery::find());
    }

    public function testThrowsExceptionWhenNotFound()
    {
        $this->expectException(NotFoundException::class);

        HttpClientDiscovery::find();
    }

    private function psr18IsInUse()
    {
        $reflection = new \ReflectionMethod(HttpClient::class, 'sendRequest');

        return $reflection->hasReturnType();
    }
}

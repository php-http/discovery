<?php

namespace tests\Http\Discovery\Unit;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\NotFoundException;
use Http\Discovery\StreamFactoryDiscovery;
use Http\Message\StreamFactory;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Stub\StreamFactoryStub;

/**
 * @group NothingInstalled
 */
class StreamFactoryDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new StreamFactoryDiscovery());
    }

    public function testFindsStreamFactory()
    {
        DiscoveryHelper::setClasses(StreamFactory::class, [['class' => StreamFactoryStub::class, 'condition' => true]]);

        $this->assertInstanceOf(StreamFactory::class, StreamFactoryDiscovery::find());
    }

    public function testThrowsExceptionWhenNotFound()
    {
        $this->expectException(NotFoundException::class);

        StreamFactoryDiscovery::find();
    }
}

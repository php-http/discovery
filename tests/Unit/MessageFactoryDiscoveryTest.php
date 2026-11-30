<?php

namespace tests\Http\Discovery\Unit;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\MessageFactoryDiscovery;
use Http\Discovery\NotFoundException;
use Http\Message\MessageFactory;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Stub\MessageFactoryStub;

/**
 * @group NothingInstalled
 */
class MessageFactoryDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new MessageFactoryDiscovery());
    }

    public function testFindsMessageFactory()
    {
        DiscoveryHelper::setClasses(MessageFactory::class, [['class' => MessageFactoryStub::class, 'condition' => true]]);

        $this->assertInstanceOf(MessageFactory::class, MessageFactoryDiscovery::find());
    }

    public function testThrowsExceptionWhenNotFound()
    {
        $this->expectException(NotFoundException::class);

        MessageFactoryDiscovery::find();
    }
}

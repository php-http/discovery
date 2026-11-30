<?php

namespace tests\Http\Discovery\Unit;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\NotFoundException;
use Http\Discovery\UriFactoryDiscovery;
use Http\Message\UriFactory;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Stub\UriFactoryStub;

/**
 * @group NothingInstalled
 */
class UriFactoryDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new UriFactoryDiscovery());
    }

    public function testFindsUriFactory()
    {
        DiscoveryHelper::setClasses(UriFactory::class, [['class' => UriFactoryStub::class, 'condition' => true]]);

        $this->assertInstanceOf(UriFactory::class, UriFactoryDiscovery::find());
    }

    public function testThrowsExceptionWhenNotFound()
    {
        $this->expectException(NotFoundException::class);

        UriFactoryDiscovery::find();
    }
}

<?php

namespace tests\Http\Discovery\Unit\Helper;

use Http\Discovery\ClassDiscovery;

/**
 * Exposes the protected ClassDiscovery::findOneByType() for tests.
 */
final class ClassDiscoveryStub extends ClassDiscovery
{
    public static function find($type)
    {
        return self::findOneByType($type);
    }
}

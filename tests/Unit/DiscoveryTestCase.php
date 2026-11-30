<?php

namespace tests\Http\Discovery\Unit;

use Http\Discovery\ClassDiscovery;
use PHPUnit\Framework\TestCase;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;

/**
 * Runs each test with only the DiscoveryHelper strategy and restores the
 * previously configured strategies afterwards, as they are global state.
 */
abstract class DiscoveryTestCase extends TestCase
{
    /**
     * @var string[]
     */
    private $strategies;

    protected function setUp(): void
    {
        $this->strategies = ClassDiscovery::getStrategies();
        ClassDiscovery::setStrategies([DiscoveryHelper::class]);
        DiscoveryHelper::clearClasses();
    }

    protected function tearDown(): void
    {
        ClassDiscovery::setStrategies($this->strategies);
        DiscoveryHelper::clearClasses();
    }
}

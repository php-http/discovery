<?php

namespace tests\Http\Discovery\Unit;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\Exception\DiscoveryFailedException;
use tests\Http\Discovery\Unit\Helper\ClassDiscoveryStub;
use tests\Http\Discovery\Unit\Helper\DiscoveryHelper;
use tests\Http\Discovery\Unit\Helper\FailedDiscoveryStrategy;
use tests\Http\Discovery\Unit\Helper\SuccessfullDiscoveryStrategy;

/**
 * @group NothingInstalled
 */
class ClassDiscoveryTest extends DiscoveryTestCase
{
    public function testIsAClassDiscovery()
    {
        $this->assertInstanceOf(ClassDiscovery::class, new ClassDiscoveryStub());
    }

    public function testThrowsExceptionWhenNoCandidateFound()
    {
        $this->expectException(DiscoveryFailedException::class);

        ClassDiscoveryStub::find('NoCandidate');
    }

    public function testReturnsClass()
    {
        DiscoveryHelper::setClasses('Foobar', [['class' => 'ClassName', 'condition' => true]]);

        $this->assertSame('ClassName', ClassDiscoveryStub::find('Foobar'));
    }

    public function testValidatesConditions()
    {
        $c0 = ['class' => 'ClassName0', 'condition' => false];
        $c0b = ['class' => 'ClassName0', 'condition' => [false, true]];
        $c0c = ['class' => 'ClassName0', 'condition' => [true, false]];
        $c0d = ['class' => 'ClassName0', 'condition' => [true, false, true]];
        $c0e = ['class' => 'ClassName0', 'condition' => [false, function () {
            throw new \RuntimeException('This should never be called');
        }]];
        $c1 = ['class' => 'ClassName1', 'condition' => true];
        $c2 = ['class' => 'ClassName2', 'condition' => false];
        $c3 = ['class' => 'ClassName3', 'condition' => true];
        DiscoveryHelper::setClasses('Foobar', [$c0, $c0b, $c0c, $c0d, $c0e, $c1, $c2, $c3]);

        $this->assertSame('ClassName1', ClassDiscoveryStub::find('Foobar'));
    }

    public function testPrependsStrategies()
    {
        DiscoveryHelper::setClasses('Foobar', [['class' => 'Added']]);

        ClassDiscovery::setStrategies([SuccessfullDiscoveryStrategy::class]);
        ClassDiscovery::prependStrategy(DiscoveryHelper::class);

        $this->assertSame('Added', ClassDiscoveryStub::find('Foobar'));
    }

    public function testRetrievesConfiguredStrategies()
    {
        $this->assertSame([DiscoveryHelper::class], ClassDiscovery::getStrategies());
    }

    public function testAppendsStrategies()
    {
        DiscoveryHelper::setClasses('Foobar', [['class' => 'Added']]);

        // Make sure our strategy is added to the list
        ClassDiscovery::setStrategies([FailedDiscoveryStrategy::class]);
        ClassDiscovery::appendStrategy(DiscoveryHelper::class);

        $this->assertSame('Added', ClassDiscoveryStub::find('Foobar'));

        // Make sure it is added last in the list
        ClassDiscovery::setStrategies([SuccessfullDiscoveryStrategy::class]);
        ClassDiscovery::appendStrategy(DiscoveryHelper::class);

        $this->assertSame('Success', ClassDiscoveryStub::find('Foobar'));
    }
}

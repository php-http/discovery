<?php

namespace tests\Http\Discovery\Unit\Stub;

use Http\Message\StreamFactory;

class StreamFactoryStub implements StreamFactory
{
    public function createStream($body = null)
    {
    }
}

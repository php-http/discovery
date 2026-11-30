<?php

namespace tests\Http\Discovery\Unit\Stub;

use Http\Client\HttpClient;
use Psr\Http\Message\RequestInterface;

class HttpClientStub implements HttpClient
{
    public function sendRequest(RequestInterface $request)
    {
    }
}

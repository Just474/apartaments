<?php

namespace Src\Controllers\MiddleWare;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Server\RequestHandlerInterface;

class AdminMiddleware
{
    public function __construct(protected ResponseFactoryInterface $responseFactory)
    {
    }

    public function __invoke(
        RequestInterface $request,
        RequestHandlerInterface $handler
    )
    {
        if (($_SESSION['role'] != '3')) {
            $response = $this->responseFactory->createResponse();

            return $response->withHeader('location','/')->withStatus(302);
        }

        return $handler->handle($request);
    }
}
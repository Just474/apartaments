<?php

namespace Src\Controllers\Auth;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class LogoutController extends Controller
{
    public function logout(
        RequestInterface $request,
        ResponseInterface $response
    )
    {
        session_destroy();
        return $response->withHeader('Location', '/login')->withStatus(302);
    }
}
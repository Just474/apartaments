<?php

namespace Src\Controllers\Auth;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class RegisterController extends Controller
{
    public function registerPage(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        return $this->renderer->render($response, 'auth/register.php');
    }

    public function register(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $login = $request->getParsedBody()['login'];
        $pass = $request->getParsedBody()['pass'];

        $exist = \ORM::forTable('users')->where('login', $login)->find_one();
        if ($exist) {
            var_dump("Данное имя уже занято");
            exit();
        }

        $user = \ORM::forTable('users')->create([
            'login' => $login,
            'pass' => $pass,
        ]);
        $user->save();
        $_SESSION['user_id'] = $user['id'];

        return $response->withHeader('Location', '/')->withStatus(302);
    }
}
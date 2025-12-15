<?php

namespace Src\Controllers\Auth;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class LoginController extends Controller
{
    public function loginPage(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        return $this->renderer->render($response, 'auth/login.php');
    }

    public function login(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $login = $request->getParsedBody()['login'];
        $pass = $request->getParsedBody()['pass'];

        $user = \ORM::forTable('users')->where('login', $login)->find_one();
        if (!$user) {
            var_dump("Данного имени не существует");
            exit();
        }
        if ($user['pass'] !== $pass) {
            var_dump($pass);
            var_dump($user['password']);
            var_dump('Не верный пароль');
            exit();
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        return $response->withHeader('location', '/')->withStatus(302);

    }
}
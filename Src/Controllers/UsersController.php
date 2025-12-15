<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class UsersController extends controller
{
    public function index
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $users = \ORM::forTable('users')->findArray();



        return $this->renderer->render($response, 'users/index.php',[
            'users' => $users
        ]);
    }

    public function createPage
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        return $this->renderer->render($response, 'users/create.php');
    }

    public function create
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $login = $request->getParsedBody()['login'];
        $pass = $request->getParsedBody()['pass'];
        $role = $request->getParsedBody()['role'];

        \ORM::forTable('users')->create([
            'login' => $login,
            'pass' => $pass,
            'role' => $role,
        ])->save();

        return $response->withHeader('Location', '/admin')->withStatus(302);

    }

    public function edit
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $id = $request->getParsedBody()['id'];
        $login = $request->getParsedBody()['login'];
        $pass = $request->getParsedBody()['pass'];
        $role = $request->getParsedBody()['role'];

        \ORM::forTable('users')
            ->findOne($id)->set([
            'login' => $login,
            'pass' => $pass,
            'role' => $role,
        ])->save();

        return $response->withHeader('Location', '/admin')->withStatus(302);
    }

    public function delete
    (
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        \ORM::forTable('users')->findOne($args['id'])->delete();

        return $response->withHeader('Location', '/admin')->withStatus(302);
    }
}
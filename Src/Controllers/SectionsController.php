<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class SectionsController extends controller
{

    public function show
    (
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {

        $section = \ORM::forTable('sections')->findOne($args['id']);
        $apartments = \ORM::forTable('apartaments')
            ->select('apartaments.id')
            ->select('apartaments.price')
            ->select('layouts.path','image')
            ->leftOuterJoin('layouts','apartaments.layout_id = layouts.id')
            ->where('section_id',$args['id'])
            ->findArray();

        return $this->renderer->render($response, 'sections/show.php',[
            'section' => $section,
            'apartments' => $apartments,
        ]);
    }
    public function createPage
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        return $this->renderer->render($response, 'sections/create.php',);
    }

    public function create
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $complex_id = $request->getParsedBody()['complex_id'];
        $floors = $request->getParsedBody()['floors'];
        $planning_date = $request->getParsedBody()['planning_date'];

        \ORM::forTable('sections')->create([
            'complex_id' => $complex_id,
            'planning_date' => $planning_date,
            'floors' => $floors,
        ])->save();

        return $response->withHeader('Location', '/')->withStatus(302);
    }

    public function editPage
    (
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        $section = \ORM::forTable('sections')->findOne($args['id']);
        $complexes = \ORM::forTable('complexes')->findArray();

        return $this->renderer->render($response, 'sections/edit.php',[
            'section' => $section,
            'complexes' => $complexes,
        ]);
    }

    public function edit
    (
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        \ORM::forTable('sections')->findOne($args['id'])->set([
            'planning_date' => $request->getParsedBody()['planning_date'],
            'floors' => $request->getParsedBody()['floors'],
            'complex_id' => $request->getParsedBody()['complex_id'],
        ])->save();
        return $response->withHeader('Location', '/')->withStatus(302);
    }

    public function delete
    (
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $id = $request->getParsedBody()['id'];
        \ORM::forTable('sections')->findOne($id)->delete();
        return $response->withHeader('Location', '/')->withStatus(302);
    }
}
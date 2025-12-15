<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Flash\Messages;
use Slim\Views\PhpRenderer;
use Src\Controllers\Services\ComplexesServices;

class ComplexesController extends controller
{

    public function __construct
    (
        PhpRenderer $renderer,
        Messages $flash,
        ComplexesServices $complexesServices
    )
    {
        parent::__construct($renderer, $flash, $complexesServices);
    }


    public function index(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $complexes = $this->complexesServices->getComplexes();

        return $this->renderer->render($response, 'index.php',[
            'complexes' => $complexes,
        ]);
    }

    public function show(
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        $complex = \ORM::forTable('complexes')->where('slug',$args['slug'])->findOne();
        $sections = \ORM::forTable('sections')->where('complex_id',$complex['id'])->findArray();

        return $this->renderer->render($response, 'complexes/show.php',[
            'complex' => $complex,
            'sections' => $sections,
        ]);
    }

    public function createPage(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        return $this->renderer->render($response, 'complexes/create.php');
    }

    public function create(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $name = $request->getParsedBody()['name'];
        $address = $request->getParsedBody()['address'];
        $latitude = $request->getParsedBody()['latitude'];
        $longitude = $request->getParsedBody()['longitude'];
        $slug = $this->complexesServices->slugify($name);

        \ORM::forTable("complexes")->create([
            'name' => $name,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'slug' => $slug,
        ])->save();

        return $response->withStatus(302)->withHeader('Location', "/");

    }

    public function editPage(
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        $id = $args['id'];
        $complex = $this->complexesServices->getComplexes($id);

        return $this->renderer->render($response, 'complexes/edit.php',[
            'complex' => $complex,
        ]);
    }

    public function edit(
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {
        $id = $args['id'];
        $name = $request->getParsedBody()['name'];
        $address = $request->getParsedBody()['address'];
        $latitude = $request->getParsedBody()['latitude'];
        $longitude = $request->getParsedBody()['longitude'];

        \ORM::forTable('complexes')->findOne($id)->set([
            'name' => $name,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'slug' => $this->complexesServices->slugify($name),
        ])->save();

        return $response->withStatus(302)->withHeader('Location', "/");
    }

    public function delete(
        RequestInterface $request,
        ResponseInterface $response,
    )
    {
        $id = $request->getParsedBody()['id'];

        \ORM::forTable('complexes')->findOne($id)->delete();
        return $response->withStatus(302)->withHeader('Location', "/");
    }
    
    public function getComplex(
        RequestInterface $request,
        ResponseInterface $response,
        $args
    )
    {

        $slug = $args['slug'];

        $query = \ORM::forTable('complexes')
            ->select('complexes.id', 'id')
            ->select('complexes.name', 'name')
            ->select('complexes.address')
            ->select('complexes.latitude')
            ->select('complexes.longitude')
            ->select('layouts.id', 'layout_id')
            ->select('layouts.path','image')
            ->leftOuterJoin('layouts', 'layouts.id = complexes.layout_id')
            ->where('complexes.slug', $slug)
            ->find_one();

        $sections = \ORM::forTable('sections')
            ->select('sections.id', 'id')
            ->select('sections.planning_date', 'planning_date')
            ->select('sections.floors', 'floors')
            ->where('complex_id', $query['id'])->findArray();


        $data = [
            'name' => $query['name'],
            'address' => $query['address'],
            'latitude' => $query['latitude'],
            'longitude' => $query['longitude'],
            'sections' => $sections,
            'layouts' => [
                'id' => $query['layout_id'],
                'image' => $query['image'],
            ]
        ];

        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);

        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json');
    }
}
<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class ApartmentsController extends Controller
{

    public function getApartments
    (
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        $data = \ORM::forTable('apartaments')
            ->select('apartaments.*')
            ->select('layouts.path','path')
            ->leftOuterJoin('layouts','layouts.id = apartaments.layout_id')
            ->findArray();

        foreach($data as $index=>$value)
        {
            $newPath = explode('/',$value['path']);
            $data[$index]['path'] = 'https://houses/' . end($newPath);
        }

        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);

        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json');


    }

    public function createPage
    (
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        return $this->renderer->render($response, 'apartments/create.php', [
            'section_id' => $_GET['section_id'],
        ]);
    }

    public function create
    (
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        $price = $request->getParsedBody()['price'];
        $section_id = $request->getParsedBody()['section_id'];
        $floor = $request->getParsedBody()['floor'];
        $rooms = $request->getParsedBody()['rooms'];

        $allowed_filetypes = array('jpg', 'svg', 'bmp', 'png', 'webp');
        $upload_path = '/img/layouts/';
        $fileName = $_FILES['image']['name'];
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        if (!in_array($ext, $allowed_filetypes)) {
            return $response->withStatus(400);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $upload_path . $fileName);


        $layout = \ORM::for_table('layouts')->create([
            'path' => $upload_path . $fileName,
        ]);
        $layout->save();


        $apartament = \ORM::forTable('apartaments')->create([
            'section_id' => $section_id,
            'price' => $price,
            'floor' => $floor,
            'rooms' => $rooms,
            'layout_id' => $layout->id()
        ])->save();

        $layout->save();

        return $response->withHeader('Location', '/')->withStatus(302);
//        \ORM::forTable('images')->create([
//            'aparatment_id' => $apartament->id,
//            'image_id' => $image->id,
//        ]);

    }

    public function editPage
    (
        RequestInterface  $request,
        ResponseInterface $response,
                          $args
    )
    {
        $apartment = \ORM::forTable('apartaments')->find_one($args['id']);

        return $this->renderer->render($response, 'apartments/edit.php',[
            'apartment' => $apartment,
        ]);
    }

    public function edit
    (
        RequestInterface  $request,
        ResponseInterface $response,
    )
    {
        $body = $request->getParsedBody();

        $apartament = \ORM::forTable('apartaments')
            ->findOne($body['id'])
            ->set([
                'price' => $body['price'],
                'floor' => $body['floor'],
                'rooms' => $body['rooms'],
            ]);
        $apartament->save();


        if (isset($_FILES['image'])) {
            $allowed_filetypes = array('jpg', 'svg', 'bmp', 'png', 'webp');
            $upload_path = '/img/layouts/';
            $fileName = $_FILES['image']['name'];
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);

            if (!in_array($ext, $allowed_filetypes)) {
                return $response->withHeader('Location', '/section/' . $apartament['section_id'])->withStatus(302);
            }

            move_uploaded_file($_FILES['image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $upload_path . $fileName);

            if ($apartament->layout_id) {
                $layout = \ORM::forTable('layouts')->findOne($apartament->layout_id);
                if ($layout) {
                    $layout->path = $upload_path . $fileName;
                    $layout->save();
                }
            } else {
                $layout = \ORM::forTable('layouts')->create([
                    'path' => $upload_path . $fileName,
                ]);
                $layout->save();
                $apartament->layout_id = $layout->id;
            }
        }

        $apartament->save();

        return $response->withHeader('Location', '/section/' . $apartament['section_id'])->withStatus(302);
    }

    public function delete
    (
        RequestInterface  $request,
        ResponseInterface $response,
                          $args
    )
    {
        $id = $args['id'];
        $apartments = \ORM::forTable('apartaments')->findOne($id);
        $apartments->delete();
        \ORM::for_table('layouts')->findOne($apartments['layout_id'])->delete();
        return $response->withHeader('Location', '/')->withStatus(302);
    }
}
<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Flash\Messages;
use Slim\Psr7\Factory\ResponseFactory;
use Slim\Views\PhpRenderer;
use Src\Controllers\UsersController;
use Src\Controllers\ApartmentsController;
use Src\Controllers\Auth\LoginController;
use Src\Controllers\Auth\LogoutController;
use Src\Controllers\Auth\RegisterController;
use Src\Controllers\ComplexesController;
use Src\Controllers\MiddleWare\AdminMiddleware;
use Src\Controllers\MiddleWare\AuthMiddleware;
use Src\Controllers\SectionsController;


require __DIR__ . '/vendor/autoload.php';

session_start();

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();


$container->set(Messages::class ,function() use($container) {
    return new Messages($_SESSION);
});

$container->set(PhpRenderer::class, function () use($container) {
    return new PhpRenderer(
        __DIR__ . '/Templates',
        [
            'flash' => $container->get(Messages::class),
        ]
    );
});


ORM::configure('mysql:host=MySQL-8.4;dbname=apartments');
ORM::configure('username', 'root');
ORM::configure('password', '');
//AUTH
$app->get('/register',[RegisterController::class,'registerPage']);
$app->post('/register',[RegisterController::class,'register']);
$app->get('/login',[LoginController::class,'loginPage']);
$app->post('/login',[LoginController::class,'login']);
$app->get('/logout',[LogoutController::class,'logout']);


$app->group('/',function() use($app){
    $app->get('/',[ComplexesController::class,'index']);

    $app->get('/complex/create',[ComplexesController::class,'createPage']);
    $app->post('/complex/create',[ComplexesController::class,'create']);
    $app->get('/complex/{slug}',[ComplexesController::class,'show']);
    $app->get('/complex/{id}/edit',[ComplexesController::class,'editPage']);
    $app->post('/complex/{id}/edit',[ComplexesController::class,'edit']);
    $app->post('/complex/{id}/delete',[ComplexesController::class,'delete']);


    $app->get('/section/create',[SectionsController::class,'createPage']);
    $app->post('/section/create',[SectionsController::class,'create']);
    $app->get('/section/{id}',[SectionsController::class,'show']);
    $app->get('/section/{id}/edit',[SectionsController::class,'editPage']);
    $app->post('/section/{id}/edit',[SectionsController::class,'edit']);
    $app->post('/section/{id}/delete',[SectionsController::class,'delete']);

    $app->get('/apartment/create',[ApartmentsController::class,'createPage']);
    $app->post('/apartment/create',[ApartmentsController::class,'create']);
    $app->get('/apartment/{id}/edit',[ApartmentsController::class,'editPage']);
    $app->post('/apartment/{id}/edit',[ApartmentsController::class,'edit']);
    $app->get('/apartment/{id}/delete',[ApartmentsController::class,'delete']);

    $app->get('/api/buildings/{slug}',[ComplexesController::class,'getComplex']);
    $app->get('/api/apartments',[ApartmentsController::class,'getApartments']);

})->add(new AuthMiddleware($container->get(ResponseFactory::class)));

$app->group('/admin',function() use($app){
    $app->get('/admin',[UsersController::class,'index']);
    $app->get('/admin/user/create',[UsersController::class,'createPage']);
    $app->post('/admin/user/create',[UsersController::class,'create']);
    $app->post('/admin/user/edit',[UsersController::class,'edit']);
    $app->get('/admin/user/{id}/delete',[UsersController::class,'delete']);
})->add(new AdminMiddleware($container->get(ResponseFactory::class)));

$app->run();



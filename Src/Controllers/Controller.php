<?php

namespace Src\Controllers;


use Slim\Flash\Messages;
use Slim\Views\PhpRenderer;
use Src\Controllers\Services\ComplexesServices;
use Src\Services\CartServices;

class Controller
{
    public function __construct(
        protected PhpRenderer $renderer,
        protected Messages $flash,
        protected ComplexesServices $complexesServices,
    )
    {
        $this->setLayout();
    }
    protected function setLayout():void
    {
        $this->renderer->setLayout('layout.php');
    }



}
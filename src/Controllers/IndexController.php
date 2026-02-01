<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Home;

class IndexController extends Controller
{
    private Home $homeModel;

    public function __construct()
    {
        $this->homeModel = new Home();
    }

    public function index(string $layout = "main"): void
    {
        $data['title'] = 'Welcome to TinyMVC';
        $data['msg'] = "A lightweight PHP framework for modern web development.";
        $this->render("index", $data, $layout);
    }

}
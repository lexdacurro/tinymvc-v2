<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Home;

class HomeController extends Controller
{
    private Home $homeModel;
    public array $actions; 
    public function __construct(array $actions = [])
    {

        $this->homeModel = new Home();
        if ($actions){
            $urlParameter = '';
            if (isset($actions[3])){
                parse_str(ltrim($actions[3],'?'), $urlParameter);
            } 
            if (isset($actions[4])){
                $urlParameter = $actions[4];
            }
            $actionsArray = array("layout" => $actions[2], "urlParameter" => $urlParameter);
            $this->actions = $actionsArray;
        }
     

    }

    public function index(): void
    {
        $layout = $this->actions['layout'];
      
        $data['title'] = 'Welcome to TinyMVC';
        $data['msg'] = "A lightweight PHP framework for modern web development.";
        $this->render("home", $data, $layout);
    }

    public function about(): void
    {
        $layout = $this->actions['layout'];
        $data['parameters'] = $this->actions['urlParameter'];
        $data['title'] = 'Test';
      
        $data['title'] = 'About TinyMVC';
        $this->render("about", $data, $layout);
    }

    public function contact(): void
    {
        $layout = $this->actions[2];
        $data['title'] = 'Contact Us';
        $this->render("contact", $data, $layout);
    }

    public function license(): void
    {
        $layout = $this->actions[2];
        $data['title'] = 'License';
        $this->render("license", $data, $layout);
    }
    public function test(): void
    {
        $layout = $this->actions['layout'];
        $data['parameters'] = $this->actions['urlParameter'];
        $data['title'] = 'Test';
   
        $this->render("test", $data, $layout);
    }

    public function send(): void
    {
        $result = $this->homeModel->record_and_send_contact($_POST);

        if ($result) {
            $this->redirect("/home/send-success");
        } else {
            $this->redirect("/home/send-error");
        }
    }
}
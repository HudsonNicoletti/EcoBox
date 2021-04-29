<?php

namespace Website\Controllers;

use Api\Models\Blog    as Blog;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Hidden;

class AdminController extends ControllerBase
{
  public function onConstruct()
  {
    if( !$this->session->has("ecobox_session") && $this->router->getControllerName() == 'admin' && $this->router->getActionName() != "index")
    {
      $this->response->redirect("/admin/logout");
    }

  }

  public function IndexAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');

    $form = new Form();

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    $element['username'] = new Text( "username" ,[
      'required' => true,
      'name' => 'username'
    ]);

    $element['password'] = new Password( "password" ,[
      'required' => true,
      'name' => 'password'
    ]);

    foreach ($element as $e)
    {
      $form->add($e);
    }

    $this->view->form = $form;
    $this->view->pick("admin/index");
  }

  public function DashboardAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');
    $this->view->pick("admin/dashboard");
  }

  public function BlogAction()
  {
    $posts = Blog::find();
    $this->view->posts = $posts;

    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');
    $this->view->pick("admin/blog");
  }


}

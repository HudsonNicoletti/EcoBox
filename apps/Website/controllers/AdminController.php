<?php

namespace Website\Controllers;

use Api\Models\Blog    as Blog;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\File,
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
    $posts = Blog::find([
      "order" => "date DESC"
    ]);
    $this->view->posts = $posts;

    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');
    $this->view->pick("admin/blog");
  }

  public function newPostAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addCss('https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css')
    ->addCss('https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css')
    ->addJs('https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js')
    ->addJs('https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js')
    ->addJs('/assets/scripts/admin.js');

    $form = new Form();

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    $element['title'] = new Text( "title" ,[
      'required' => true,
      'name' => 'title'
    ]);

    $element['file'] = new File( "file" ,[
      'required' => true,
      'name' => 'file'
    ]);

    $element['text'] = new Textarea( "text" ,[
      'required' => true,
      'name' => 'text',
      'id' => 'ckeditor'
    ]);

    foreach ($element as $e)
    {
      $form->add($e);
    }

    $this->view->form = $form;
    $this->view->pick("admin/new");
  }

  public function editPostAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addCss('https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css')
    ->addCss('https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css')
    ->addJs('https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js')
    ->addJs('https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js')
    ->addJs('/assets/scripts/admin.js');

    $post = Blog::findFirstBySlug($this->dispatcher->getParam("slug"));

    $form = new Form();

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    $element['slug'] = new Hidden( "slug" ,[
      'name'  => "slug",
      'value' => $post->slug
    ]);

    $element['title'] = new Text( "title" ,[
      'required' => true,
      'name' => 'title',
      'value' => $post->title
    ]);

    $element['file'] = new File( "file" ,[
      'name' => 'file'
    ]);

    $element['text'] = new Textarea( "text" ,[
      'required' => true,
      'name' => 'text',
      'id' => 'ckeditor',
      'value' => $post->text
    ]);

    foreach ($element as $e)
    {
      $form->add($e);
    }

    $this->view->form = $form;
    $this->view->pick("admin/edit");
  }

  public function removePostAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');

    $post = Blog::findFirstBySlug($this->dispatcher->getParam("slug"));

    $form = new Form();

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    $element['slug'] = new Hidden( "slug" ,[
      'name'  => "slug",
      'value' => $post->slug
    ]);

    foreach ($element as $e)
    {
      $form->add($e);
    }

    $this->view->form = $form;
    $this->view->pick("admin/remove");
  }

  public function FormsAction()
  {
    $this->assets
    ->addCss('/assets/stylesheets/admin.css')
    ->addJs('/assets/scripts/admin.js');
    $this->view->pick("admin/forms");
  }
}

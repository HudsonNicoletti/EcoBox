<?php

namespace Website\Controllers;

class BlogController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("blog/index");
  }
  public function blogpostAction()
  {
    $url_slug = $this->dispatcher->getParam("slug","string");
    $this->view->pick("blog/post");
  }
}

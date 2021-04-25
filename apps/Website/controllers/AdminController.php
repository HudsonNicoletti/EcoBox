<?php

namespace Website\Controllers;

class AdminController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("admin/index");
  }

  public function DashboardAction()
  {
    $this->view->pick("admin/dashboard");
  }

  public function blogpostAction()
  {
    $url_slug = $this->dispatcher->getParam("slug","string");
    $this->view->pick("blog/post");
  }
}

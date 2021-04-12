<?php

namespace Website\Controllers;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("index/index");
  }
}

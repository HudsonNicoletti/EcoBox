<?php

namespace Form\Controllers;


class FormController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("index/index");
  }

}

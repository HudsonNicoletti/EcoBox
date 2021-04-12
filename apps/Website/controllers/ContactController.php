<?php

namespace Website\Controllers;

class ContactController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("contact/index");
  }
  public function EmailAction()
  {
    // $this->dispatcher->getParam("username","string");
  }
}

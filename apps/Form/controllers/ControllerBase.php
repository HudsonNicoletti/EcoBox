<?php

namespace Form\Controllers;

use Phalcon\Mvc\Controller;

# call all controllers available from api namespace
use Form\Controllers as Form;

class ControllerBase extends Controller
{

  public function initialize()
  {
    $this->assets
    ->addCss('/assets/stylesheets/form.css')
    ->addJs('/assets/scripts/form.js');

  }

  protected function isEmail($str)
  {
    return preg_match("/^[_\.0-9a-zA-Z-]+@([0-9a-zA-Z][0-9a-zA-Z-]+\.)+[a-zA-Z]{2,6}$/i", $str );
  }


}

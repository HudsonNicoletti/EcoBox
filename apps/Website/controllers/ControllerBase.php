<?php

namespace Website\Controllers;

use Phalcon\Mvc\Controller;

# call all controllers available from api namespace
use Api\Controllers as API;

class ControllerBase extends Controller
{

  public function initialize()
  {
    $this->assets
    ->addCss('assets/stylesheets/animate.css')
    ->addCss('assets/stylesheets/responsive.css')
    ->addCss('assets/stylesheets/main.css')
    ->addJs('assets/scripts/jquery.min.js')
    ->addJs('assets/scripts/scroll.js')
    ->addJs('assets/scripts/app.js');

  }

}

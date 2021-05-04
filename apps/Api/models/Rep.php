<?php

namespace Api\Models;

class Rep extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource("rep");
  }
}

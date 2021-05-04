<?php

namespace Api\Models;

class Professional extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource("professional");
  }
}

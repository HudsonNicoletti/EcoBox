<?php

namespace Api\Models;

class Address extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource("address");
  }
}

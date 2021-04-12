<?php

$router->add("/english", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'Language',
  'action'     => 'change',
  'language'   => 'english'
]);

$router->add("/portuguese", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'Language',
  'action'     => 'change',
  'language'   => 'portuguese'
]);

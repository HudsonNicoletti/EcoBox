<?php

$router->add("/contato", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'contact',
  'action'     => 'index'
]);

$router->add("/contato/enviar", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'contact',
  'action'     => 'email'
])->via(["POST"]);

$router->add("/blog", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'blog',
  'action'     => 'index'
]);

$router->add("/blog/{slug:[a-zA-Z0-9\_\-]+}", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'blog',
  'action'     => 'blogpost'
]);

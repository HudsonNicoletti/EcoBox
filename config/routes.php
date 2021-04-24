<?php

$router->add("/contato/enviar", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'contact',
  'action'     => 'email'
])->via(["POST"]);

$router->add("/instagram", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'index',
  'action'     => 'instagram'
])->via(["GET"]);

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

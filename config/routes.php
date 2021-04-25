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

$router->add("/admin", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'admin',
  'action'     => ($active_session) ? "dashboard" : "index"
]);

$router->add("/admin/login", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'admin',
  'action'     => 'login'
])->via(["POST"]);

$router->add("/admin/logout", [
  "namespace"  => "Website\Controllers",
  "module"     => "Website",
  'controller' => 'admin',
  'action'     => 'logout'
]);

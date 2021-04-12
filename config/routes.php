<?php
/**
  * this file is calling for all routes in the routes folder for better seperation.
  *
**/
$files = glob( __DIR__ . '/routes/*.php');

foreach ($files as $file) {
    require($file);
}

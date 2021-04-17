<?php

namespace Website\Controllers;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    $photos = [];
    $medias = $this->insta->getMedias('ecoboxengenharia');
    for ($i=0; $i <= 7; $i++) {
      array_push($photos, $medias[$i]->getImageHighResolutionUrl());
    }

    $this->view->instaPhotos = $photos;
    $this->view->pick("index/index");
  }

}

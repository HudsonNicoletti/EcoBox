<?php

namespace Website\Controllers;

class IndexController extends ControllerBase
{
  public $photos = [];

  public function IndexAction()
  {

    $instagram = $this->instagramImages();

    $this->view->instaPhotos = $this->photos;
    $this->view->pick("index/index");
  }

  public function instagramImages()
  {
    $medias = $this->insta->getCurrentTopMediasByTagName('ecoboxengenharia');
    $count = (count($medias) >= 7 ? 8 : count($medias));

    for ($i=0; $i < $count ; $i++) {
      array_push($this->photos, [ $medias[$i]->getImageHighResolutionUrl(), $medias[$i]->getLink() ]);
    }
  }

}

<?php

namespace Website\Controllers;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    // $photos = [];
    // // $medias = $this->insta->getCurrentTopMediasByTagName('energiasolar');
    // $medias = $this->insta->getMedias('ecoboxengenharia',8);
    // $count = (count($medias) >= 7 ? 8 : count($medias));
    //
    // for ($i=0; $i < $count ; $i++) {
    //   array_push($photos, $medias[$i]->getImageHighResolutionUrl());
    // }

    $this->view->instaPhotos = $photos;
    $this->view->pick("index/index");
  }

}

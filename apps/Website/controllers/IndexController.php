<?php

namespace Website\Controllers;


use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;

class IndexController extends ControllerBase
{
  public $photos = [];

  public function IndexAction()
  {
    $form = new Form();

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken()
      ]);

      $element['name'] = new Text( "name" ,[
        'required' => true,
      ]);
      $element['last'] = new Text( "last" ,[
        'required' => true,
      ]);
      $element['email'] = new Text( "email" ,[
        'required' => true,
      ]);
      $element['phone'] = new Text( "phone" ,[
        'required' => false,
      ]);
      $element['msg'] = new Textarea( "msg" ,[
        'required' => false,
      ]);

      foreach ($element as $e)
      {
        $form->add($e);
      }

    $instagram = $this->instagramImages();

    $this->view->form = $form;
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

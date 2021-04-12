<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller;

class LanguageController extends ControllerBase
{
  public function setBestLangauge()
  {
    $lang = substr($this->request->getBestLanguage(),0,2);

    $new_lang = $this->changeLanguage($lang);

    return $new_lang;
  }

  public function changeLanguage($language)
  {
    switch($language)
    {
      case 'pt': $this->cookies->set("website_lang","pt"); break;
      case 'en': $this->cookies->set("website_lang","en"); break;
      default:   $this->cookies->set("website_lang","en"); break;
    }

    return $this->cookies->get("website_lang")->getValue();
  }
}

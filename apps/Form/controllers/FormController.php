<?php

namespace Form\Controllers;


class FormController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("index/index");
  }

  public function DadosAction()
  {

    $this->view->selection =  $this->_form->options;
    $this->view->states = $this->_form->states;

    switch ($this->request->getPost("type","string")) {
      case 'pf':
        $this->view->pick("pf/index");
      break;

      case 'pj':
        $this->view->pick("pj/index");
      break;
    }

  }

}

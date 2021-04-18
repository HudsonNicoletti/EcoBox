<?php

namespace Website\Controllers;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;


class ContactController extends ControllerBase
{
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

    $this->view->form = $form;
    $this->view->pick("contact/index");
  }

  
  public function EmailAction()
  {
    $this->response->setContentType("application/json");
    $response = "";
    $name  = $this->request->getPost("name");
    $last  = $this->request->getPost("last");
    $email = $this->request->getPost("email");
    $phone = $this->request->getPost("phone");
    $msg   = $this->request->getPost("msg");

      try
      {
        if(!$this->request->isPost() || !$this->request->isAjax()):
          throw new \Exception("Request Method Is Invalid");

        elseif(!$email || !$this->isEmail($email)):
          throw new \Exception("E-Mail Preenchido Invalido");

        elseif(!$this->security->checkToken()):
          throw new \Exception("Invalid CSRF Token");
        endif;
      }
      catch (\Exception $e)
      {
        $response = $e->getMessage();
      }

      # send email
      $this->mail->functions->From       = $email;
      $this->mail->functions->FromName   = $name;

      $this->mail->functions->addAddress($this->configuration->mail->email,  $this->configuration->mail->name);
      $this->mail->functions->Subject = "{$name} {$last}, Entrou em contato pelo site!";

      $this->mail->functions->Body = $msg;

      // $this->mail->functions->Body = (new Mustache)->render(file_get_contents(__DIR__."/../../../templates/mail.tpl"), [
      //   'PASSWORD_RESET' => true,
      //   'SENDER'  => $this->configuration->app->title,
      //   'LOGO'    => 'data: '.mime_content_type("assets/manager/images/{$this->configuration->app->logo}").';base64,'.base64_encode(file_get_contents("assets/manager/images/{$this->configuration->app->logo}")),
      //   'CODE'    => $code,
      //   'LINK'    => $this->request->getHttpHost().$this->rhyno_url."/login/confirmation/{$hash}",
      //   'DATE'    => (new \DateTime())->format($this->configuration->app->date_format)
      // ]);

      if(!$this->mail->functions->send())
      {
        $response = "Não foi possível enviar, tente novamente";
      }
      $this->mail->functions->ClearAddresses();

      return $this->response->setJsonContent([
        "response" =>  $response
      ]);

      $this->response->send();
      $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);

  }
}

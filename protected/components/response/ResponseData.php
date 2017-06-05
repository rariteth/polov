<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ResponseData
{
  protected $redirectUrl;

  protected $validationErrors;

  protected $scrollTo;

  protected $event;

  public function setEvent($eventName, $data)
  {
    $this->event = [
      'eventName' => $eventName,
      'data' => $data
    ];

    return $this;
  }

  public function setRedirect($url)
  {
    $this->redirectUrl = $url;

    return $this;
  }

  public function call($callback, $data)
  {
    return $this;
  }

  public function scrollTo($selectorTo, $time = null, $topMargin = null)
  {
    $this->scrollTo = ['to' => $selectorTo];

    if( $time )
      $this->scrollTo['time'] = $time;

    if( $topMargin )
      $this->scrollTo['topMargin'] = $topMargin;

    return $this;
  }

  public function setValidationErrors($errors)
  {
    $this->validationErrors = $errors;
    $this->setEvent('error.validation', '');

    return $this;
  }

  public function getJson()
  {
    $data = ['status' => 'ok'];

    if( $this->scrollTo )
      $response['scrollTo'] = $this->scrollTo;

    if( $this->redirectUrl )
      $data['redirect'] = $this->redirectUrl;

    if( $this->validationErrors )
      $data['validateErrors'] = $this->validationErrors;

    if( $this->event )
      $data['event'] = $this->event;

    return json_encode($data);
  }

  public function getHtml()
  {
    return '';
  }
}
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

  protected $scrollToMessage;

  protected $events;

  protected $formMessage;

  protected $hideElements;

  protected $showElements;

  protected $callbacks;

  protected $reload = false;

  public function addEvent($eventName, $data)
  {
    $this->events[] = [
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
    $this->callbacks[$callback] = $data;

    return $this;
  }

  public function hideElement($elementId)
  {
    $this->hideElements[] = $elementId;
  }

  public function showElement($elementId)
  {
    $this->showElements[] = $elementId;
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

  public function scrollToMessage()
  {
    $this->scrollToMessage = true;

    return $this;
  }

  public function setValidationErrors($errors)
  {
    $this->validationErrors = $errors;
    $this->addEvent('error.validation', '');

    return $this;
  }

  public function setReload($value)
  {
    $this->reload = (bool) $value;
  }

  public function setFormMessage($formMessage)
  {
    $this->formMessage = $formMessage;
  }

  public function getJson()
  {
    $data = ['status' => 'ok'];

    if( $this->scrollTo )
      $data['scrollTo'] = $this->scrollTo;

    if( $this->redirectUrl )
      $data['redirect'] = $this->redirectUrl;

    if( $this->validationErrors )
      $data['validateErrors'] = $this->validationErrors;

    if( $this->formMessage )
      $data['messageForm'] = $this->formMessage;

    if( $this->callbacks )
      $data['callbacks'] = $this->callbacks;

    if( $this->hideElements )
      $data['hideElements'] = $this->hideElements;

    if( $this->showElements )
      $data['showElements'] = $this->showElements;

    if( $this->events )
      $data['events'] = $this->events;

    if ($this->reload)
      $data['reload'] = $this->reload;

    return json_encode($data);
  }

  public function getHtml()
  {
    return '';
  }
}
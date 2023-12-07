<?php
class GCaptchaValidator extends CValidator
{
  protected function validateAttribute($object, $attribute)
  {
    $recaptchaResponse = Yii::app()->request->getPost(GCaptchaWidget::$captchaFieldName);
    
    if( $this->sessionValid() && empty($recaptchaResponse))
      return;
    
    $response = null;
    $reCaptcha = new ReCaptcha(GCaptcha::getSecretKey());
    
    if( $recaptchaResponse )
      $response = $reCaptcha->verifyResponse($_SERVER["REMOTE_ADDR"], $recaptchaResponse);
    
    if( $response != null && $response->success &&  $response->score >= GCaptcha::getMinScore())
    {
      Yii::app()->session->add(GCaptcha::$sessionKey, time());
    }
    else
    {
      Yii::app()->session->remove(GCaptcha::$sessionKey);
      $this->addError($object, $attribute, 'Проверка не пройдена');
    }
  }
  
  protected function sessionValid()
  {
    $diffTime = '-1 minutes';
    return Yii::app()->session->get(GCaptcha::$sessionKey, 0) > strtotime($diffTime);
  }
}
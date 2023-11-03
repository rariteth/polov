<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 */
class GCaptchaWidget extends CWidget
{
  public $model;
  
  public $attribute;
  
  public static $classRecaptchaDiv = 'g-recaptcha';
  
  public static $captchaFieldName = 'g-recaptcha-response';
  
  protected $textHint = 'Защита от спама reCAPTCHA
    <a href="https://policies.google.com/privacy" target="_blank">Конфиденциальность</a> и
    <a href="https://policies.google.com/terms" target="_blank">Условия использования</a>';
  
  public function run()
  {
    $this->registerScript();
    
    $name = CHtml::resolveName($this->model, $this->attribute);
    $id = CHtml::getIdByName($name);
    echo CHtml::tag('div', ['id' => $id, 'class' => static::$classRecaptchaDiv], '');
  
    $this->createHint();
  }
  
  protected function createHint()
  {
    echo CHtml::tag('div', ['style' => 'font-size: 1.2rem; line-heigh: 1.5; color:#a99282;'], $this->textHint);
    
    Yii::app()->getClientScript()->registerCss("reCaptchaCssLoad".__CLASS__, "
      .grecaptcha-badge { visibility: hidden; }
    ");
    Yii::app()->clientScript->registerScript("reCaptchaCssScriptLoad".__CLASS__, "
      $('.".static::$classRecaptchaDiv."').closest('form').css('display', 'grid');
    ", CClientScript::POS_END);
  }
  
  protected function registerScript()
  {

  }
}

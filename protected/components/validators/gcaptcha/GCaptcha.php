<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 * GCaptcha V2
 * получение ключа https://www.google.com/recaptcha/admin#list
 */
class GCaptcha extends CWidget
{
  public $model;
  
  public $attribute;
  
  public $layout = '';
  
  public static $sessionKey = 'g-recaptcha-valid';
  
  public function run()
  {
    static::removeSession();
    
    $version = static::getVersion();
    $classWidget = "GCaptchaWidget{$version}";
    
    if( class_exists($classWidget) )
    {
      Yii::app()->controller->widget($classWidget, array(
        'model' => $this->model,
        'attribute' => $this->attribute,
      ));
    }
    else
    {
      throw new CHttpException(500, "Класс {$classWidget} не существует!");
    }
  }
  
  public static function removeSession()
  {
    Yii::app()->session->remove(static::$sessionKey);
  }
  
  public static function getVersion()
  {
    return env('GCAPTCHA_VERSION', 0);
  }
  
  public static function getSiteKey()
  {
    return env('GCAPTCHA_SITEKEY', 0);
  }
  
  public static function getSecretKey()
  {
    return env('GCAPTCHA_SECRETKEY', 0);
  }
  
  public static function getMinScore()
  {
    return env('MIN_SCORE', 0.5);
  }
}

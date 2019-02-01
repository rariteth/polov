<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models
 * @method static Settings model(string $class = __CLASS__)
 * @property integer $id
 * @property string $param
 * @property string $value
 * @property string $notice
 */
Yii::import('frontend.share.components.SActiveRecord');

class Settings extends SActiveRecord
{
  public function getValueToParam($param = null)
  {
    if( !$param )
      return null;
    
    return $this->findByAttributes(['param' => $param]);
  }
  
}